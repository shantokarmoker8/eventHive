import bcrypt from "bcryptjs";
import { NextFunction, Request, RequestHandler, Response } from "express";

const register: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    const { name, email, password, role } = req.body;

    const hashedPassword = await bcrypt.hash(password, 10);
  } catch (error) {}
};
