import { pool } from "./db";

const createTableQuery = `
  CREATE TABLE IF NOT EXISTS users(

  id SERIAL PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  email VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(300) NOT NULL,
  role VARCHAR(25) CHECK (role IN ('admin','member')) DEFAULT 'member'


  )

`;

export const initDatabase = async () => {
  await pool.query(createTableQuery);
  console.log("database table created");
};
