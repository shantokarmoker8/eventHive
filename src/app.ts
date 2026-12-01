import express, { Application, Request, Response, NextFunction } from "express";
import cors from "cors";

import authRouter from "./modules/auth/auth.routes";
import eventRouter from "./modules/event/event.route";
import bookingRouter from "./modules/booking/booking.route";
import globalErrorHandler from "./middlewares/globalErrorHandler";

const app: Application = express();

app.use(cors());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

app.use("/api/v1/auth", authRouter);
app.use("/api/v1/events", eventRouter);
app.use("/api/v1/bookings", bookingRouter);

app.use((req: Request, res: Response, next: NextFunction) => {
  const error = new Error(`Not found - ${req.originalUrl}`);
  (error as Error & { statusCode: number }).statusCode = 404;
  next(error);
});

app.use(globalErrorHandler);

export default app;
