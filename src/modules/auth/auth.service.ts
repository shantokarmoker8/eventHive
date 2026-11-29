import { pool } from "../../config/db";
import { jwtHelpers } from "../../utils/jwtHelpers";
import { passwordHelpers } from "../../utils/passwordHelpers";
import { IUser } from "./auth.interface";

const signup = async (payload: IUser) => {
  const { name, email, password, role = "attendee" } = payload;
  const hashedPassword = await passwordHelpers.hashPassword(password);

  try {
    const result = await pool.query(
      `INSERT INTO users(name, email, password, role)
    VALUES($1, $2,$3,$4) RETURNING id, name, email, role, created_at, updated_at
    
    `,
      [name, email, hashedPassword, role],
    );

    return result.rows[0];
  } catch (error) {
    if (error instanceof Error) {
      const pgError = error as { code?: string };
      if (pgError.code === "23505") {
        throw new Error("Email already exists");
      }
    }
  }
};

const login = async (email: string, password: string) => {
  const isUserExist = await pool.query<IUser>(
    "SELECT * FROM users WHERE email=$1",
    [email],
  );

  const user = isUserExist.rows[0];
  if (!user) {
    throw new Error("Invalid email or password");
  }
  const isPasswordMatched = await passwordHelpers.compareHash(
    password,
    user.password,
  );

  if (!isPasswordMatched) {
    throw new Error("Invalid email or password");
  }

  const token = jwtHelpers.genarateToken({
    id: user.id,
    role: user.role,
  });

  return { user, token };
};

export const authService = {
  signup,
  login,
};
