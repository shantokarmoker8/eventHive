import app from "./app";
import config from "./config";
import { pool } from "./config/db";
import { initDatabase } from "./config/initDB";

const startServer = async () => {
  try {
    const time = await pool.query("SELECT NOW()");
    console.log("database connect successfully", time.rows[0].now);

    initDatabase();

    app.listen(config.port, () => {
      console.log(`http://localhost:${config.port}`);
    });
  } catch (error) {
    console.error(`failed to connect : ${error}`);
  }
};

startServer();
