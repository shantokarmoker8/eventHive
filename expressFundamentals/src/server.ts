import express, {
  type Application,
  type Request,
  type Response,
} from "express";

import { Pool } from "pg";

const app: Application = express();
const port = 5000;
//?===============[MIDDLE WARE]=============
app.use(express.json());
app.use(express.text());
app.use(express.urlencoded({ extended: true }));

const pool = new Pool({
  connectionString:
    "postgresql://neondb_owner:npg_PDtWj2dOu3yA@ep-lucky-voice-a1u3c83s.ap-southeast-1.aws.neon.tech/neondb?sslmode=false&channel_binding=require",
});

// console.log(pool);

const initDb = async () => {
  try {
    await pool.query(`
  CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    age INT,
    is_Active BOOLEAN DEFAULT true,
    create_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
  );
`);
    console.log("database connected!!");
  } catch (error) {
    console.log(error);
  }
};

initDb();
//?===============[GET]=============

app.get("/", (req: Request, res: Response) => {
  // res.send("this root route");
  console.log(req);
  res.status(200).json({
    success: true,
    message: "this is root route",
    author: "mak",
  });
});

//?===============[POST]=============

app.post("/api/v1/users", async (req: Request, res: Response) => {
  // console.log(req.body);
  const { name, email, password, age } = req.body;
  // console.log(password);
  res.status(200).json({
    success: true,
    message: "this is a text api",
    // date: { name, age },
  });
});

app.listen(port, () => {
  console.log(`The express server is running on the port ${port}`);
});
