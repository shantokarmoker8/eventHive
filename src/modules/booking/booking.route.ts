import { Router } from "express";
import { authMiddleware } from "../../middlewares/auth.middlewars";
import { bookingController } from "./booking.controller";

const bookingRouter = Router();

bookingRouter.post(
  "/",
  authMiddleware.verifyToken,
  authMiddleware.authrizedRoles("attendee", "organizer"),
  bookingController.createBooking,
);

bookingRouter.get(
  "/",
  authMiddleware.verifyToken,
  bookingController.getMyBookings,
);

bookingRouter.patch(
  "/:id/cancel",
  authMiddleware.verifyToken,
  bookingController.cancelBooking,
);

export default bookingRouter;
