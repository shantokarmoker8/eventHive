import express from "express";
const app = express();
const port = 5000;

app.get("/", (req, res) => {
  // res.send("this root route");
  res.status(200).json({
    success: true,
    message: "this is root route",
    author: "mak",
  });
});

app.listen(port, () => {
  console.log(`The express server is running on the port ${port}`);
});
