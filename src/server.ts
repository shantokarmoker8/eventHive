import app from "./app";
import config from "./config";
import { pool } from "./config/db";

const startServer = async () => {
  try {
    const time = await pool.query("SELECT NOW()");
    console.log("database connect successfully", time.rows[0].now);
    app.listen(config.port, () => {
      console.log(`http://localhost:${config.port}`);
    });
  } catch (error) {
    console.error(`failed to connect : ${error}`);
  }
};

startServer();
