import { Request, Response } from "express";
import { bookService } from "./book.service";

const createBook = async (req: Request, res: Response) => {
  try {
    const result = bookService.createBook(req.body);

    res.send({
      message: "Book created successfully",
      data: result,
    });
  } catch (error) {
    res.send({
      message: error instanceof Error ? error.message : "something with wrong",
      data: error,
    });
  }
};

export const bookController = {
  createBook,
};
