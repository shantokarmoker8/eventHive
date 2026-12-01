import app from "./app";
import config from "./config";
import { pool } from "./config/db";
import { initDatabase } from "./config/initDB";

const startServer = async () => {
  try {
    await pool.query(`
      SELECT current_database(), current_schema(), current_user
    `);

    await initDatabase();

    app.listen(config.port);
  } catch (error) {
    process.exit(1);
  }
};

startServer();
