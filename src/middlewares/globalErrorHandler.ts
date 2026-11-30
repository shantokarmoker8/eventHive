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

  const pgError = err as Error & { code?: string };

  if (pgError.code === "23514") {
    res.status(400).json({
      success: false,
      message: "Invalid data: Check constraint violation",
    });
    return;
  }

  if (pgError.code === "23502") {
    res.status(400).json({
      success: false,
      message: "Required field is missing",
    });
    return;
  }

  const statusCode = err instanceof AppError ? err.statusCode : 500;
  const message =
    err instanceof AppError ? err.message : "internal server error";

  res.status(statusCode).json({
    success: false,
    message,
  });
};

export default globalErrorHandler;
