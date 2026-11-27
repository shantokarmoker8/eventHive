import { NextFunction, Request, Response } from "express";

const globalErrorHandler = (
  err: any,
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  let satusCode = err.statusCode ?? 500;
  let message = err.message || "internal server error";
  let errDetails = err;

  if (err.code === "23505") {
    message = "please change the isbn number";
  }
  res.status(satusCode).send({
    message,
    error: errDetails,
  });
};

export default globalErrorHandler;
