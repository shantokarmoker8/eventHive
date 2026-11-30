import { pool } from "../../config/db";
import { IEvent } from "./event.interface";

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
export const eventService = {
  createEvent,
  getAllEvents,
  getSingleEvent,
};
