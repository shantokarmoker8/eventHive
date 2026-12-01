import jwt, { JwtPayload, SignOptions } from "jsonwebtoken";
import config from "../config";

const genarateToken = (payload: JwtPayload): string => {
  const expiresIn = config.jwt_expires_in || "1d";

  const options: SignOptions = {
    expiresIn: expiresIn as NonNullable<SignOptions["expiresIn"]>,
  };

  return jwt.sign(payload, config.jwt_secret as jwt.Secret, options);
};

const verifyToken = (token: string) => {
  return jwt.verify(token, config.jwt_secret as jwt.Secret);
};

export const jwtHelpers = {
  genarateToken,
  verifyToken,
};
