import bcrypt from "bcryptjs";
import { pool } from "../../db";
import jwt from "jsonwebtoken";

const loginUserIntoDB = async (payload: {
  email: string;
  password: string;
}) => {
  const { email, password } = payload;

  const user = await pool.query(
    `
    SELECT * FROM users WHERE email=$1

    `,
    [email],
  );

  // console.log(user.rows[0]);
  if (user.rowCount === 0) {
    throw new Error("invalid credentials");
  }
  const matchPassword = await bcrypt.compare(password, user.rows[0].password);
  if (!matchPassword) {
    throw new Error("invalid credentials");
  }

  if (!user.rows[0].is_active) {
    throw new Error("access denied!!");
  }

  const jwtPayload = {
    id: user.rows[0].id,
    name: user.rows[0].name,
    email: user.rows[0].email,
  };

  const accessTocken = jwt.sign(jwtPayload, "sosolslowo", { expiresIn: "1d" });
  return { accessTocken, user: user.rows[0] };
};

export const authService = {
  loginUserIntoDB,
};
