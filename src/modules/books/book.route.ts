import { Router } from "express";
import { bookController } from "./book.controller";

const bookRouter = Router();

bookRouter.post("/", bookController.createBook);

export default bookRouter;
