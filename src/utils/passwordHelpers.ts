import bcrypt from "bcryptjs";

const hashPassword = async (plainPassword: string) => {
  return await bcrypt.hash(plainPassword, 10);
};

const compareHash = async (plainPassword: string, hashPassword: string) => {
  return await bcrypt.compare(plainPassword, hashPassword);
};
console.log("Password helpers:", typeof hashPassword);
export const passwordHelpers = {
  hashPassword,
  compareHash,
};
