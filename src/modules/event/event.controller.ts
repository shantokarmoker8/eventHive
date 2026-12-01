import { NextFunction, Request, RequestHandler, Response } from "express";
import { eventService } from "./event.service";
import AppError from "../../utils/appError";

const createEvent: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    if (!req.user) {
      throw new AppError(401, "Unauthorized");
    }
    const result = await eventService.createEvent(req.body, req.user.id);

    res.status(201).send({
      success: true,
      message: "Event created successfully",
      data: result,
    });
  } catch (error) {
    next(error);
  }
};

const getAllEvents: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    const result = await eventService.getAllEvents(
      req.query.search as string | undefined,
    );

    res.status(200).send({
      success: true,
      message: "Events retrieved successfully",
      data: result,
    });
  } catch (error) {
    next(error);
  }
};

const getSingleEvent: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    const id = Number(req.params.id);

    if (!Number.isInteger(id) || id <= 0) {
      throw new AppError(400, "Invalid event ID");
    }

    const result = await eventService.getSingleEvent(id);

    if (!result) {
      throw new AppError(404, "Event not found");
    }
    res.status(200).send({
      success: true,
      message: "Event retrieved successfully",
      data: result,
    });
  } catch (error) {
    next(error);
  }
};

const updateEvent: RequestHandler = async (req, res, next) => {
  try {
    const id = Number(req.params.id);

    if (!Number.isInteger(id) || id <= 0) {
      throw new AppError(400, "Invalid event ID");
    }

    if (!req.user) {
      throw new AppError(401, "Unauthorized");
    }

    const result = await eventService.updateEvent(id, req.body, req.user.id);

    res.status(200).send({
      success: true,
      message: "Event updated successfully",
      data: result,
    });
  } catch (error) {
    next(error);
  }
};

const deleteEvent: RequestHandler = async (req, res, next) => {
  try {
    const id = Number(req.params.id);

    if (!Number.isInteger(id) || id <= 0) {
      throw new AppError(400, "Invalid event ID");
    }

    if (!req.user) {
      throw new AppError(401, "Unauthorized");
    }

    await eventService.deleteEvent(id, req.user.id);

    res.status(200).send({
      success: true,
      message: "Event deleted successfully",
      data: null,
    });
  } catch (error) {
    next(error);
  }
};
export const eventController = {
  createEvent,
  getAllEvents,
  getSingleEvent,
  updateEvent,
  deleteEvent,
};
