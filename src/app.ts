import cors from "cors";
import authRouter from "./modules/auth/auth.routes";

import globalErrorHandler from "./middlewares/globalErrorHandler";

import express, { Application, NextFunction, Request, Response } from "express";
const app: Application = express();
app.use(cors({ origin: "http://localhost:8000/" }));
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

app.get("/", (req: Request, res: Response) => {
  res.send({ message: "hello world" });
});

app.use("/api/v1/auth", authRouter);

app.use((req: Request, res: Response, next: NextFunction) => {
  const error = new Error(`not found - ${req.originalUrl}`);
  error.statusCode = 404;
  next(error);
});
app.use(globalErrorHandler);
export default app;
