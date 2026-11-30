import { Router } from "express";
import { eventController } from "./event.controller";
import { authMiddleware } from "../../middlewares/auth.middlewars";

const eventRouter = Router();

eventRouter.post(
  "/",
  authMiddleware.verifyToken,
  authMiddleware.authrizedRoles("organizer"),
  eventController.createEvent,
);
eventRouter.get("/", eventController.getAllEvents);
eventRouter.get("/:id", eventController.getSingleEvent);

eventRouter.patch(
  "/:id",
  authMiddleware.verifyToken,
  authMiddleware.authrizedRoles("organizer"),
  eventController.updateEvent,
);

eventRouter.delete(
  "/:id",
  authMiddleware.verifyToken,
  authMiddleware.authrizedRoles("organizer"),
  eventController.deleteEvent,
);
export default eventRouter;
