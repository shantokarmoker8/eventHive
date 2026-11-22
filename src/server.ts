import express, {
  type Application,
  type Request,
  type Response,
} from "express";

const app: Application = express();
const port = 5000;

app.use(express.json());
app.use(express.text());
app.use(express.urlencoded());

app.get("/", (req: Request, res: Response) => {
  // res.send("root route");
  res.status(200).json({
    success: true,
    message: "this is root route",
    author: "karmoker",
  });
});

app.post("/", async (req: Request, res: Response) => {
  // console.log(req.body);

  const { name, age, password } = req.body;
  console.log(password);
  res.status(200).json({
    success: true,
    message: "this is test api",
    data: { name, age },
  });
});

app.listen(port, () => {
  console.log(`http://localhost:${port}/`);
});
