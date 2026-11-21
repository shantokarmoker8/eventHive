//? ============= IMPORT =============

import express, { type Request, type Response } from "express";
const app = express();
const port = 5000;

//* ============= GET =============

app.get("/", (req: Request, res: Response) => {
  // res.send("hello world");

  res.status(200).json({
    success: true,
    message: "this is root route",
    author: "mak",
  });
});

//? ============= LISTEN =============

app.listen(port, () => {
  console.log(`http://localhost:${port}/`);
});
