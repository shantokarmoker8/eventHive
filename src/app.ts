import express, { Application, Request, Response } from "express";
import cors from "cors";
import authRouter from "./modules/auth/auth.routes";
const app: Application = express();
app.use(cors({ origin: "http://localhost:8000/" }));
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

app.get("/", (req: Request, res: Response) => {
  res.send({ message: "hello world" });
});

app.use("/api/auth", authRouter);

export default app;
