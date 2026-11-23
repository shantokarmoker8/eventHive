export interface Iuser {
  name: string;
  email: string;
  password: string;
  age?: number | null;
}

export interface IUserUpdate {
  name?: string;
  email?: string;
  password?: string;
  age?: number | null;
  is_Active: boolean;
}
