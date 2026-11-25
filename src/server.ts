import app from "./app";
import config from "./config";

const startServer = () => {
  try {
    app.listen(config.port, () => {
      console.log(`http://localhost:${config.port}`);
    });
  } catch (error) {
    console.error(`failed to connect : ${error}`);
  }
};

startServer();
