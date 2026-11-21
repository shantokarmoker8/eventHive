//? ============= IMPORT =============

import express from "express";
const app = express();
const port = 5000;

//* ============= GET =============

app.get("/", (req, res) => {
  res.send("hello world");
});

//? ============= LISTEN =============

app.listen(port, () => {
  console.log(`http://localhost:${port}/`);
});
