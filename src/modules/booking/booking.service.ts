import { pool } from "../../config/db";
import AppError from "../../utils/appError";
import { IBooking } from "./booking.interface";

const createBooking = async (payload: IBooking, attendeeId: number) => {
  const client = await pool.connect();

  try {
    await client.query("BEGIN");
    const eventResult = await client.query(
      `SELECT * FROM events WHERE id = $1 FOR UPDATE`,
      [payload.event_id],
    );

    if (!eventResult.rows[0]) {
      throw new AppError(404, "Event not found");
    }

    const event = eventResult.rows[0];

    if (event.available_seats < payload.seats) {
      throw new AppError(400, "Not enough available seats");
    }

    const totalPrice = Number(event.price) * payload.seats;
    const bookingResult = await client.query(
      `INSERT INTO bookings (event_id, attendee_id, seats, total_price)
        VALUES ($1, $2, $3, $4)
        RETURNING *`,
      [payload.event_id, attendeeId, payload.seats, totalPrice],
    );
    await client.query(
      `UPDATE events
   SET available_seats = available_seats - $1,
       updated_at = CURRENT_TIMESTAMP
   WHERE id = $2`,
      [payload.seats, payload.event_id],
    );
    await client.query("COMMIT");
    return bookingResult.rows[0];
  } catch (error) {
    await client.query("ROLLBACK");
    throw error;
  } finally {
    client.release();
  }
};

const getMyBookings = async (attendeeId: number) => {
  const result = await pool.query(
    `SELECT
      bookings.*,
      events.title,
      events.date,
      events.location
      FROM bookings
      JOIN events ON bookings.event_id = events.id
      WHERE bookings.attendee_id = $1
      ORDER BY bookings.created_at DESC`,
    [attendeeId],
  );

  return result.rows;
};

const cancelBooking = async (bookingId: number, attendeeId: number) => {
  const client = await pool.connect();

  try {
    await client.query("BEGIN");

    const bookingResult = await client.query(
      `SELECT * FROM bookings
       WHERE id = $1 AND attendee_id = $2
       FOR UPDATE`,
      [bookingId, attendeeId],
    );

    if (!bookingResult.rows[0]) {
      throw new AppError(404, "Booking not found");
    }

    const booking = bookingResult.rows[0];

    if (booking.status === "cancelled") {
      throw new AppError(400, "Booking already cancelled");
    }
    await client.query(
      `UPDATE bookings
   SET status = 'cancelled',
       updated_at = CURRENT_TIMESTAMP
   WHERE id = $1`,
      [bookingId],
    );
    await client.query(
      `UPDATE events
   SET available_seats = available_seats + $1,
       updated_at = CURRENT_TIMESTAMP
   WHERE id = $2`,
      [booking.seats, booking.event_id],
    );
    await client.query("COMMIT");
    return { message: "Booking cancelled successfully" };
  } catch (error) {
    await client.query("ROLLBACK");
    throw error;
  } finally {
    client.release();
  }
};

export const bookingService = {
  createBooking,
  getMyBookings,
  cancelBooking,
};
