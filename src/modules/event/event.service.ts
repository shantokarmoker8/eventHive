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
    WHERE
      ($1::TEXT IS NULL OR
       title ILIKE $1 OR
       description ILIKE $1)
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
  console.log("Event ID:", id);
  console.log("Organizer ID from token:", organizerId);
  const existingEvent = await pool.query(
    `SELECT total_seats, available_seats, organizer_id
     FROM events WHERE id = $1`,
    [id],
  );

  if (!existingEvent.rows[0]) {
    throw new AppError(404, "Event not found");
  }
  console.log(
    "Organizer ID from database:",
    existingEvent.rows[0].organizer_id,
  );
  if (Number(existingEvent.rows[0].organizer_id) !== Number(organizerId)) {
    throw new AppError(403, "You are not authorized to update this event");
  }

  const fields = Object.keys(payload) as (keyof IUpdateEvent)[];

  if (fields.length === 0) {
    throw new AppError(400, "At least one field is required");
  }

  const values: (string | number | Date)[] = fields.map(
    (field) => payload[field] as string | number | Date,
  );

  if (payload.total_seats !== undefined) {
    const soldSeats =
      existingEvent.rows[0].total_seats - existingEvent.rows[0].available_seats;

    const newAvailableSeats = payload.total_seats - soldSeats;

    if (newAvailableSeats < 0) {
      throw new AppError(400, "Total seats cannot be less than booked seats");
    }

    values.push(newAvailableSeats);
  }

  let setClause = fields
    .map((field, index) => `${field} = $${index + 1}`)
    .join(", ");

  if (payload.total_seats !== undefined) {
    setClause += `, available_seats = $${values.length}`;
  }
  const result = await pool.query(
    `
      UPDATE events
      SET ${setClause}, updated_at = CURRENT_TIMESTAMP
      WHERE id = $${values.length + 1}
      AND organizer_id = $${values.length + 2}
      RETURNING *
    `,
    [...values, id, organizerId],
  );

  return result.rows[0];
};

const deleteEvent = async (id: number, organizerId: number) => {
  const existingEvent = await pool.query(
    `SELECT total_seats, available_seats, organizer_id
   FROM events WHERE id = $1`,
    [id],
  );

  if (!existingEvent.rows[0]) {
    throw new AppError(404, "Event not found");
  }
  console.log("Event owner ID:", existingEvent.rows[0].organizer_id);
  console.log("Logged-in organizer ID:", organizerId);
  if (Number(existingEvent.rows[0].organizer_id) !== Number(organizerId)) {
    throw new AppError(403, "You are not authorized to delete this event");
  }
  const bookingResult = await pool.query(
    `SELECT id FROM bookings
   WHERE event_id = $1
   AND status = 'confirmed'
   LIMIT 1`,
    [id],
  );

  if (bookingResult.rows.length > 0) {
    throw new AppError(400, "Cannot delete event with confirmed bookings");
  }
  const result = await pool.query(
    `
    DELETE FROM events
    WHERE id = $1
    AND organizer_id = $2
    RETURNING *
  `,
    [id, organizerId],
  );

  return result.rows[0];
};
export const eventService = {
  createEvent,
  getAllEvents,
  getSingleEvent,
  updateEvent,
  deleteEvent,
};
