import { NextFunction, Request, RequestHandler, Response } from "express";

import { authService } from "./auth.service";

const signup: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    console.log("Signup body:", req.body);
    const result = await authService.signup(req.body);

    res.send({
      message: "user signup successfully",
      data: result,
    });
  } catch (error: unknown) {
    res.send({
      message: error instanceof Error ? error.message : "something with wrong",
      data: error,
    });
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
    res.send({
      message: error instanceof Error ? error.message : "something with wrong",
      data: error,
    });
  }
};

export const authController = {
  signup,
  login,
};
