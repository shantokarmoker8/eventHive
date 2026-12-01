import { NextFunction, Request, RequestHandler, Response } from "express";
import { jwtHelpers } from "../utils/jwtHelpers";
import { JwtPayload } from "jsonwebtoken";
import AppError from "../utils/appError";

const verifyToken: RequestHandler = (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  const authHeader = req.headers.authorization;

  if (!authHeader) {
    return next(new AppError(401, "Unauthorized: Access token is required"));
  }

  const parts = authHeader.trim().split(/\s+/);

  const token =
    parts.length === 1
      ? parts[0]
      : parts.length === 2 && parts[0]?.toLowerCase() === "bearer"
        ? parts[1]
        : null;

  if (!token) {
    return next(new AppError(401, "Unauthorized: Invalid access token"));
  }

  try {
    const decoded = jwtHelpers.verifyToken(token);

    req.user = decoded as JwtPayload;

    next();
  } catch {
    next(new AppError(401, "Unauthorized: Invalid or expired token"));
  }
};

const authrizedRoles = (...roles: string[]) => {
  return (req: Request, res: Response, next: NextFunction) => {
    if (!req.user || !roles.includes(req.user.role)) {
      return next(new AppError(403, "Forbidden: You don't have access"));
    }

    next();
  };
};

export const authMiddleware = {
  verifyToken,
  authrizedRoles,
};
