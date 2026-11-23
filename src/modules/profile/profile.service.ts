import { pool } from "../../db";

const createProfileIntoDB = async (payload: any) => {
  const { user_id, bio, address, phone, gender } = payload;

  const user = await pool.query(
    `
    SELECT * FROM users WHERE id=$1
    
    `,
    [user_id],
  );
  if (user.rowCount === 0) {
    throw new Error("user not exist");
  }
  const result = await pool.query(
    `
    INSERT INTO profile (user_id, bio, address, phone, gender) VALUES ($1, $2,$3,$4,$5) RETURNING *
    
    `,
    [user_id, bio, address, phone, gender],
  );
  return result;
};

export const profileService = {
  createProfileIntoDB,
};

/*CREATE TABLE IF NOT EXISTS profile(
      id SERIAL PRIMARY KEY,
      user_id INT UNIQUE REFERENCES users(id) ON DELETE CASCADE,

      bio TEXT,
      address TEXT,
      phone VARCHAR(15),
      gender VARCHAR(15),
      created_at TIMESTAMP DEFAULT NOW(),
      updated_at TIMESTAMP DEFAULT NOW()*/
