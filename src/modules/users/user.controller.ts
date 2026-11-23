import type { Request, Response } from "express";
import { pool } from "../../db/index";
import { userService } from "./user.service";

const createUser = async (req: Request, res: Response) => {
  // console.log(req.body);

  try {
    const result = await userService.createUserIntoDB(req.body);
    // console.log(result);
    res.status(201).json({
      success: true,
      message: "USER CREATED",
      data: result.rows[0],
    });
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: error?.message,
      error: error,
    });
  }
};

export const userController = {
  createUser,
};
