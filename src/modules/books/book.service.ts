import { pool } from "../../config/db";
import { IBook } from "./book.interface";

const createBook = async (payload: IBook) => {
  const { title, description, athor, isbn, total_copies, available_copis } =
    payload;

  const result = await pool.query(
    `

      INSERT INTO books(title, description, athor, isbn, total_copies, available_copis) VALUES($1,$2,$3,$4,$5, $6) RETURNING *


    `,
    [title, description, athor, isbn, total_copies, available_copis],
  );

  return result.rows[0];
};

const getBooks = async (search: string) => {
  let sql = `SELECT * FROM books`;
  let params: any[] = [];
  if (search) {
    sql = `SELECT * FROM books WHERE title ILIKE $1 OR description ILIKE $1`;
    params = [`%${search}%`];
  }
  const result = await pool.query(sql, params);

  return result.rows;
};

export const bookService = {
  createBook,
  getBooks,
};
