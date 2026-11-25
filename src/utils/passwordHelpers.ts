import bcrypt from "bcryptjs";

const hashPassword = async (plainPassword: string) => {
  await bcrypt.hash(plainPassword, 10);
};

const compareHash = async (plainPassword: string, hashPassword: string) => {
  return await bcrypt.compare(plainPassword, hashPassword);
};

export const passwordHelpers = {
  hashPassword,
  compareHash,
};
