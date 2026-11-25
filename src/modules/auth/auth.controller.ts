import bcrypt from "bcryptjs";
import { NextFunction, Request, RequestHandler, Response } from "express";
import { passwordHelpers } from "../../utils/passwordHelpers";
import { pool } from "../../config/db";

const register: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    const { name, email, password, role } = req.body;

    const hashedPassword = passwordHelpers.hashPassword(password);

    const result = await pool.query(
      `INSERT INTO users(name, email, password, role)
    VALUES($1, $2,$3,$4)
    
    `,
      [name, email, password, role],
    );

    res.send({
      message: "user register successfully",
      data: result,
    });
  } catch (error: unknown) {
    res.send({
      message: error instanceof Error ? error.message : "something with wrong",
      data: error,
    });
  }
};

export const authController = {
  register,
};
