import app from "./app";
import config from "./config";
import { pool } from "./config/db";
import { initDatabase } from "./config/initDB";

const startServer = async () => {
  try {
    const time = await pool.query(`
  SELECT current_database(), current_schema(), current_user
`);

    console.log("Connected DB:", time.rows[0]);
    await initDatabase();

    app.listen(config.port, () => {
      console.log(`http://localhost:${config.port}`);
    });
  } catch (error) {
    console.error(`failed to connect : ${error}`);
  }
};

startServer();
