import { NextFunction, Request, RequestHandler, Response } from "express";
import { jwtHelpers } from "../utils/jwtHelpers";
import { JwtPayload } from "jsonwebtoken";
import AppError from "../utils/appError";

const verifyToken: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  const authHeader = req.headers.authorization;

  if (!authHeader) {
    throw new Error("Access Denied");
  }

  const token = authHeader.split(" ")[1];

  if (!token) {
    throw new Error("Access Denied");
  }

  try {
    const decoded = jwtHelpers.verifyToken(token);
    req.user = decoded as JwtPayload;
    console.log("Decoded User:", req.user);
    next();
  } catch {
    throw new Error("invalid or expired token");
  }
};

const authrizedRoles = (...roles: string[]) => {
  return (req: Request, res: Response, next: NextFunction) => {
    if (!req.user || !roles.includes(req.user.role)) {
      throw new AppError(403, "Forbidden: You don't have access");
    }
    next();
  };
};

export const authMiddleware = {
  verifyToken,
  authrizedRoles,
};
