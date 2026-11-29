import { NextFunction, Request, Response } from "express";

const globalErrorHandler = (
  err: any,
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  let satusCode = err.statusCode ?? 500;
  let message = err.message || "internal server error";

  if (err.code === "23505") {
    satusCode = 409;
    message = "Email already exists";
  }
  res.status(satusCode).json({
    success: false,
    message,
  });
};

export default globalErrorHandler;
