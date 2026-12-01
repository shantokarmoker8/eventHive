import { NextFunction, Request, RequestHandler, Response } from "express";
import { bookingService } from "./booking.service";
import AppError from "../../utils/appError";

const createBooking: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    if (!req.user) {
      throw new AppError(401, "Unauthorized");
    }

    const result = await bookingService.createBooking(req.body, req.user.id);

    res.status(201).send({
      success: true,
      message: "Tickets booked successfully",
      data: result,
    });
  } catch (error) {
    next(error);
  }
};

const getMyBookings: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    if (!req.user) {
      throw new AppError(401, "Unauthorized");
    }

    const result = await bookingService.getMyBookings(req.user.id);

    res.status(200).send({
      success: true,
      message: "Bookings retrieved successfully",
      data: result,
    });
  } catch (error) {
    next(error);
  }
};

const cancelBooking: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    const bookingId = Number(req.params.id);

    if (!Number.isInteger(bookingId) || bookingId <= 0) {
      throw new AppError(400, "Invalid booking ID");
    }

    if (!req.user) {
      throw new AppError(401, "Unauthorized");
    }

    const result = await bookingService.cancelBooking(bookingId, req.user.id);

    res.status(200).send({
      success: true,
      message: "Booking cancelled successfully",
      data: result,
    });
  } catch (error) {
    next(error);
  }
};

export const bookingController = {
  createBooking,
  getMyBookings,
  cancelBooking,
};
