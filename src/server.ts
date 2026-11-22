import express, {
  type Application,
  type Request,
  type Response,
} from "express";

const app: Application = express();
const port = 5000;

app.get("/", (req: Request, res: Response) => {
  res.send("root route");
});

app.listen(port, () => {
  console.log(`http://localhost:${port}/`);
});
