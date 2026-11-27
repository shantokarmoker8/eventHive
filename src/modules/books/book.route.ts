import { Router } from "express";
import { bookController } from "./book.controller";

const bookRouter = Router();

bookRouter.post("/", bookController.createBook);
bookRouter.get("/", bookController.getBooks);
bookRouter.patch("/:id", bookController.updateBook);

export default bookRouter;
