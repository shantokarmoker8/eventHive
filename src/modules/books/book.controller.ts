import { NextFunction, Request, RequestHandler, Response } from "express";
import { bookService } from "./book.service";

const createBook: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    const result = await bookService.createBook(req.body);

    res.send({
      message: "Book created successfully",
      data: result,
    });
  } catch (error: unknown) {
    // res.send({
    //   message: error instanceof Error ? error.message : "something with wrong",
    //   data: error,
    // });

    next(error);
  }
};

const getBooks: RequestHandler = async (req: Request, res: Response) => {
  try {
    const result = await bookService.getBooks(req.query.search as string);

    res.send({
      message: "Book retrived successfully",
      data: result,
    });
  } catch (error) {
    res.send({
      message: error instanceof Error ? error.message : "something with wrong",
      data: error,
    });
  }
};
const updateBook: RequestHandler = async (req: Request, res: Response) => {
  try {
    const id = req.params.id;
    const result = await bookService.updateBook(id as string, req.body);

    res.send({
      message: "Book update successfully",
      data: result,
    });
  } catch (error) {
    res.send({
      message: error instanceof Error ? error.message : "something with wrong",
      data: error,
    });
  }
};

const deleteBook: RequestHandler = async (req: Request, res: Response) => {
  try {
    const id = req.params.id;
    const result = await bookService.deleteBook(id as string);

    res.send({
      message: "Book delete successfully",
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
  getBooks,
  updateBook,
  deleteBook,
};
