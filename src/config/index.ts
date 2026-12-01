import dotenv from "dotenv";

dotenv.config();

const config = {
  port: process.env.PORT,
  node_env: process.env.NODE_ENV,
  connection_string: process.env.DATABASE_URL,
  jwt_secret: process.env.JWT_SECRET,
  jwt_expires_in: process.env.JWT_EXPIRES_IN || "1d",
};

export default config;
