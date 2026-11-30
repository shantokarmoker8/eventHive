import { NextFunction, Request, Response } from "express";
import AppError from "../utils/appError";

const globalErrorHandler = (
  err: unknown,
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  console.error("Global Error:", err);
  if (!(err instanceof Error)) {
    res.status(500).json({
      success: false,
      message: "Internal server error",
    });
    return;
  }
  let statusCode = err instanceof AppError ? err.statusCode : 500;
  let message = err instanceof AppError ? err.message : "internal server error";

  res.status(statusCode).json({
    success: false,
    message,
  });
};

export default globalErrorHandler;
