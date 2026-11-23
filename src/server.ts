import app from "./app";
import config from "./config";
import { initDB } from "./db/index";

const main = async () => {
  initDB();
  app.listen(config.port, () => {
    console.log(`http://localhost:${config.port}/`);
  });
};

main();
