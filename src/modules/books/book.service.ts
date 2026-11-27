import { pool } from "../../config/db";
import { IBook } from "./book.interface";

const createBook = async (payload: IBook) => {
  const { title, description, isbn, total_copies, available_copis } = payload;

  const result = await pool.query(
    `

      INSERT INTO books(title, description, isbn, total_copies, available_copis) VALUES($1,$2,$3,$4,$5)


    `,
    [title, description, isbn, total_copies, available_copis],
  );
};
