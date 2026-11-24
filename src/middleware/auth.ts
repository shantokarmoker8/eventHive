import type { NextFunction, Request, Response } from "express";
import jwt from "jsonwebtoken";
import config from "../config";

const auth = (req: Request, res: Response, next: NextFunction) => {
  // console.log("this is protected route");

  // console.log(req.headers.authorization);

  const token = req.headers.authorization;

  if (!token) {
    res.status(401).json({
      success: false,
      message: "unauthorized access",
    });
  }

  const decode = jwt.verify(token, config.jwt_secret);

  next();
};
export default auth;
