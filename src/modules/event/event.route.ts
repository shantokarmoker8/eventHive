import { Router } from "express";
import { eventController } from "./event.controller";

const eventRouter = Router();

eventRouter.post(
  "/",
  (req, res, next) => {
    console.log("Event POST route hit");
    next();
  },
  eventController.createEvent,
);

export default eventRouter;
