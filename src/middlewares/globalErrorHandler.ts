import { ErrorRequestHandler } from "express";
import AppError from "../utils/appError";

const globalErrorHandler: ErrorRequestHandler = (err, req, res, next) => {
  if (err instanceof AppError) {
    res.status(err.statusCode).json({
      success: false,
      message: err.message,
    });
    return;
  }

  const pgError = err as { code?: string };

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

  res.status(500).json({
    success: false,
    message: "internal server error",
  });
};

export default globalErrorHandler;
