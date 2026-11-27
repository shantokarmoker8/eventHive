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

const updateBook = async (id: string, payload: Partial<IBook>) => {
  const { title, description, athor, isbn, total_copies, available_copis } =
    payload;
  console.log("Update Payload:", payload);
  console.log("Author:", athor);
  const result = await pool.query(
    `
      
    UPDATE books SET
    title = COALESCE($1, title),
    description = COALESCE($2, description),
    athor = COALESCE($3, athor),
    isbn = COALESCE($4, isbn),
    total_copies = COALESCE($5, total_copies),
    available_copis = COALESCE($6, available_copis)
    WHERE id = $7 RETURNING *
    `,
    [
      title ?? null,
      description ?? null,
      athor ?? null,
      isbn ?? null,
      total_copies ?? null,
      available_copis ?? null,
      id,
    ],
  );
  return result.rows[0];
};

const deleteBook = async (id: string) => {
  const result = await pool.query(
    `

    DELETE FROM books WHERE id=$1
    `,
    [id],
  );

  return result.rows;
};

export const bookService = {
  createBook,
  getBooks,
  updateBook,
  deleteBook,
};
