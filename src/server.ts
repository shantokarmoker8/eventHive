import app from "./app";
const port = process.env.PORT || 8000;

const startServer = () => {
  try {
    app.listen(port, () => {
      console.log(`http://localhost:${port}`);
    });
  } catch (error) {
    console.error(`failed to connect : ${error}`);
  }
};

startServer();
