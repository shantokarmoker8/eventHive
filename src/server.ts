import express from "express";

const app = express();
const port = 5000;

app.get("/", (req, res) => {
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
