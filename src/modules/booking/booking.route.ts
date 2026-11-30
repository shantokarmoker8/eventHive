import { Router } from "express";
import { authMiddleware } from "../../middlewares/auth.middlewars";
import { bookingController } from "./booking.controller";

const bookingRouter = Router();

bookingRouter.post(
  "/",
  authMiddleware.verifyToken,
  authMiddleware.authrizedRoles("attendee"),
  bookingController.createBooking,
);

bookingRouter.get(
  "/my-bookings",
  authMiddleware.verifyToken,
  authMiddleware.authrizedRoles("attendee"),
  bookingController.getMyBookings,
);

bookingRouter.patch(
  "/:id/cancel",
  authMiddleware.verifyToken,
  authMiddleware.authrizedRoles("attendee"),
  bookingController.cancelBooking,
);

export default bookingRouter;
