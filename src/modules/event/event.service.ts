import { pool } from "../../config/db";
import AppError from "../../utils/appError";
import { IEvent, IUpdateEvent } from "./event.interface";

const createEvent = async (payload: IEvent, organizerId: number) => {
  const { title, description, category, date, location, total_seats, price } =
    payload;

  const result = await pool.query(
    `
      INSERT INTO events (
        title,
        description,
        category,
        date,
        location,
        total_seats,
        available_seats,
        price,
        organizer_id
      )
      VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9)
      RETURNING *
    `,
    [
      title,
      description,
      category,
      date,
      location,
      total_seats,
      total_seats,
      price,
      organizerId,
    ],
  );

  return result.rows[0];
};

const getAllEvents = async (search?: string) => {
  const result = await pool.query(
    `
      SELECT *
      FROM events
      WHERE (
        $1::TEXT IS NULL
        OR title ILIKE $1
        OR description ILIKE $1
      )
      ORDER BY created_at DESC
    `,
    [search ? `%${search}%` : null],
  );

  return result.rows;
};

const getSingleEvent = async (id: number) => {
  const result = await pool.query(
    `
      SELECT
        events.*,
        json_build_object(
          'id', users.id,
          'name', users.name,
          'email', users.email
        ) AS organizer
      FROM events
      JOIN users ON events.organizer_id = users.id
      WHERE events.id = $1
    `,
    [id],
  );

  return result.rows[0];
};

const updateEvent = async (
  id: number,
  payload: IUpdateEvent,
  organizerId: number,
) => {
  const client = await pool.connect();

  try {
    await client.query("BEGIN");

    const existingEvent = await client.query(
      `
        SELECT id, organizer_id
        FROM events
        WHERE id = $1
        FOR UPDATE
      `,
      [id],
    );

    if (!existingEvent.rows[0]) {
      throw new AppError(404, "Event not found");
    }

    if (Number(existingEvent.rows[0].organizer_id) !== Number(organizerId)) {
      throw new AppError(403, "Forbidden: You don't have access");
    }

    const allowedFields = [
      "title",
      "description",
      "category",
      "date",
      "location",
      "total_seats",
      "price",
    ] as const;

    const fields = allowedFields.filter(
      (field) => payload[field] !== undefined,
    );

    if (fields.length === 0) {
      throw new AppError(400, "At least one field is required");
    }

    const values: (string | number | Date)[] = fields.map(
      (field) => payload[field] as string | number | Date,
    );

    if (payload.total_seats !== undefined) {
      const bookingResult = await client.query(
        `
          SELECT COALESCE(SUM(tickets_booked), 0) AS sold_seats
          FROM bookings
          WHERE event_id = $1
          AND status = 'confirmed'
        `,
        [id],
      );

      const soldSeats = Number(bookingResult.rows[0].sold_seats);
      const newAvailableSeats = payload.total_seats - soldSeats;

      if (newAvailableSeats < 0) {
        throw new AppError(400, "Total seats cannot be less than booked seats");
      }

      values.push(newAvailableSeats);
    }

    const setClause = fields
      .map((field, index) => `${field} = $${index + 1}`)
      .join(", ");

    const availableSeatsClause =
      payload.total_seats !== undefined
        ? `, available_seats = $${values.length}`
        : "";

    const result = await client.query(
      `
        UPDATE events
        SET ${setClause}${availableSeatsClause},
            updated_at = CURRENT_TIMESTAMP
        WHERE id = $${values.length + 1}
        RETURNING *
      `,
      [...values, id],
    );

    await client.query("COMMIT");

    return result.rows[0];
  } catch (error) {
    await client.query("ROLLBACK");
    throw error;
  } finally {
    client.release();
  }
};

const deleteEvent = async (id: number, organizerId: number) => {
  const client = await pool.connect();

  try {
    await client.query("BEGIN");

    const existingEvent = await client.query(
      `
        SELECT id, organizer_id
        FROM events
        WHERE id = $1
        FOR UPDATE
      `,
      [id],
    );

    if (!existingEvent.rows[0]) {
      throw new AppError(404, "Event not found");
    }

    if (Number(existingEvent.rows[0].organizer_id) !== Number(organizerId)) {
      throw new AppError(403, "Forbidden: You don't have access");
    }

    const bookingResult = await client.query(
      `
        SELECT id
        FROM bookings
        WHERE event_id = $1
        AND status = 'confirmed'
        LIMIT 1
      `,
      [id],
    );

    if (bookingResult.rows.length > 0) {
      throw new AppError(400, "Cannot delete event with confirmed bookings");
    }

    const result = await client.query(
      `
        DELETE FROM events
        WHERE id = $1
        RETURNING *
      `,
      [id],
    );

    await client.query("COMMIT");

    return result.rows[0];
  } catch (error) {
    await client.query("ROLLBACK");
    throw error;
  } finally {
    client.release();
  }
};

export const eventService = {
  createEvent,
  getAllEvents,
  getSingleEvent,
  updateEvent,
  deleteEvent,
};
