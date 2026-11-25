import dotenv from "dotenv";
import path from "path";

dotenv.config({ path: path.join(process.cwd(), ".env") });

const config = {
  port: process.env.PORT,
  node_env: process.env.NODE_ENV,
  database_url: process.env.DATEBASE_URL,
  jwt_secret: process.env.JWT_SECRET,
};

export default config;
