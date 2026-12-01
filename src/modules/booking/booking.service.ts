import { pool } from "../../config/db";
import AppError from "../../utils/appError";
import { IBooking } from "./booking.interface";

const createBooking = async (payload: IBooking, attendeeId: number) => {
  if (!Number.isInteger(payload.event_id) || payload.event_id <= 0) {
    throw new AppError(400, "Invalid event ID");
  }

  if (
    !Number.isInteger(payload.tickets_booked) ||
    payload.tickets_booked <= 0
  ) {
    throw new AppError(400, "Tickets must be a positive integer");
  }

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

    if (Number(event.organizer_id) === Number(attendeeId)) {
      throw new AppError(403, "Forbidden: You don't have access");
    }

    if (new Date(event.date).getTime() < Date.now()) {
      throw new AppError(400, "Cannot book an event that has already passed");
    }

    if (event.available_seats < payload.tickets_booked) {
      throw new AppError(400, "Not enough available seats");
    }

    const totalPrice = Number(event.price) * payload.tickets_booked;

    const bookingResult = await client.query(
      `INSERT INTO bookings (
        event_id,
        attendee_id,
        tickets_booked,
        total_price
      )
      VALUES ($1, $2, $3, $4)
      RETURNING *`,
      [payload.event_id, attendeeId, payload.tickets_booked, totalPrice],
    );

    await client.query(
      `UPDATE events
       SET available_seats = available_seats - $1,
           updated_at = CURRENT_TIMESTAMP
       WHERE id = $2`,
      [payload.tickets_booked, payload.event_id],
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
      bookings.id,
      json_build_object(
        'id', events.id,
        'title', events.title,
        'date', events.date,
        'location', events.location
      ) AS event,
      bookings.tickets_booked,
      bookings.total_price,
      bookings.status,
      bookings.created_at
    FROM bookings
    JOIN events ON bookings.event_id = events.id
    WHERE bookings.attendee_id = $1
    ORDER BY bookings.created_at DESC`,
    [attendeeId],
  );

  return result.rows;
};

const cancelBooking = async (bookingId: number, attendeeId: number) => {
  if (!Number.isInteger(bookingId) || bookingId <= 0) {
    throw new AppError(400, "Invalid booking ID");
  }

  const client = await pool.connect();

  try {
    await client.query("BEGIN");

    const initialBooking = await client.query(
      `SELECT event_id FROM bookings WHERE id = $1`,
      [bookingId],
    );

    if (!initialBooking.rows[0]) {
      throw new AppError(404, "Booking not found");
    }

    const eventResult = await client.query(
      `SELECT id, date FROM events WHERE id = $1 FOR UPDATE`,
      [initialBooking.rows[0].event_id],
    );

    if (!eventResult.rows[0]) {
      throw new AppError(404, "Event not found");
    }

    const event = eventResult.rows[0];

    const bookingResult = await client.query(
      `SELECT * FROM bookings WHERE id = $1 FOR UPDATE`,
      [bookingId],
    );

    if (!bookingResult.rows[0]) {
      throw new AppError(404, "Booking not found");
    }

    const booking = bookingResult.rows[0];

    if (Number(booking.attendee_id) !== Number(attendeeId)) {
      throw new AppError(403, "Forbidden: You don't have access");
    }

    if (booking.status === "cancelled") {
      throw new AppError(409, "Booking already cancelled");
    }

    if (new Date(event.date).getTime() < Date.now()) {
      throw new AppError(400, "Cannot cancel booking after event date");
    }

    const updatedBooking = await client.query(
      `UPDATE bookings
       SET status = 'cancelled',
           updated_at = CURRENT_TIMESTAMP
       WHERE id = $1
       RETURNING *`,
      [bookingId],
    );

    await client.query(
      `UPDATE events
       SET available_seats = available_seats + $1,
           updated_at = CURRENT_TIMESTAMP
       WHERE id = $2`,
      [booking.tickets_booked, booking.event_id],
    );

    await client.query("COMMIT");

    return updatedBooking.rows[0];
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
