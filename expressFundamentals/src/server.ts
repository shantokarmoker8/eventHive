import express, {
  type Application,
  type Request,
  type Response,
} from "express";
const app: Application = express();
const port = 5000;
//?===============[MIDDLE WARE]=============
app.use(express.json());
app.use(express.text());
app.use(express.urlencoded({ extended: true }));
//?===============[GET]=============

app.get("/", (req: Request, res: Response) => {
  // res.send("this root route");
  console.log(req);
  res.status(200).json({
    success: true,
    message: "this is root route",
    author: "mak",
  });
});

//?===============[POST]=============

app.post("/", async (req: Request, res: Response) => {
  // console.log(req.body);
  const { name, age, password } = req.body;
  // console.log(password);
  res.status(200).json({
    success: true,
    message: "this is a text api",
    date: { name, age },
  });
});

app.listen(port, () => {
  console.log(`The express server is running on the port ${port}`);
});
