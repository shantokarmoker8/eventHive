import { pool } from "../../config/db";
import { IBook } from "./book.interface";

const createBook = async (payload: IBook) => {
  const { title, description, author, isbn, total_copies, available_copis } =
    payload;

  const result = await pool.query(
    `

      INSERT INTO books(title, description, author, isbn, total_copies, available_copis) VALUES($1,$2,$3,$4,$5, $6) RETURNING *


    `,
    [title, description, author, isbn, total_copies, available_copis],
  );

  return result.rows[0];
};

export const bookService = {
  createBook,
};
