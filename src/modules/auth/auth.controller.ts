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
      (role && !["attendee", "organizer"].includes(role))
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
    const { user, token } = await authService.login(email, password);
    res.send({
      message: "user login successfully",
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
