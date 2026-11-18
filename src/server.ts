import express, {
  type Application,
  type Request,
  type Response,
} from "express";

const app: Application = express();
const port = 5000;

app.use(express.json());
app.use(express.text());
app.use(express.urlencoded({ extended: true }));

app.get("/", (req: Request, res: Response) => {
  // res.send("this is root route");
  // console.log(req);
  res.status(200).json({
    success: true,
    message: "this is root route",
    author: "shanto",
  });
});

app.post("/", async (req: Request, res: Response) => {
  // console.log(req.body);

  const body = req.body;

  res.status(200).json({
    success: true,
    message: "this is a test api",
    data: body,
  });
});

app.listen(port, () => {
  console.log(`http://localhost:${port}/`);
});
