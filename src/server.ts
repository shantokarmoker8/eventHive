import express, {
  type Application,
  type Request,
  type Response,
} from "express";

const app: Application = express();
const port = 5000;

app.get("/", (req: Request, res: Response) => {
  // res.send("this is root route");

  res.status(200).json({
    success: true,
    message: "this is root route",
    author: "shanto",
  });
});

app.listen(port, () => {
  console.log(`http://localhost:${port}/`);
});
