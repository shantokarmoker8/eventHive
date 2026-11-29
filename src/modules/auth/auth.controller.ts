import { NextFunction, Request, RequestHandler, Response } from "express";

import { authService } from "./auth.service";
import AppError from "../../utils/appError";

const signup: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    const { name, email, password, role } = req.body;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (
      !name?.trim() ||
      !email?.trim() ||
      !emailRegex.test(email) ||
      !password?.trim() ||
      (role !== undefined && !["attendee", "organizer"].includes(role))
    ) {
      throw new AppError(400, "Validation Error");
    }

    const result = await authService.signup(req.body);

    res.status(201).json({
      success: true,
      message: "User registered successfully",
      data: result,
    });
  } catch (error: unknown) {
    next(error);
  }
};

const login: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    const { email, password } = req.body;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email?.trim() || !emailRegex.test(email) || !password?.trim()) {
      throw new AppError(400, "Validation Error");
    }
    const { user, token } = await authService.login(email, password);

    res.status(200).json({
      success: true,
      message: "Login successful",
      data: { user, token },
    });
  } catch (error: unknown) {
    next(error);
  }
};

export const authController = {
  signup,
  login,
};
