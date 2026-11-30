import { NextFunction, Request, RequestHandler, Response } from "express";
import { eventService } from "./event.service";

const createEvent: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    if (!req.user) {
      throw new Error("Unauthorized");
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

const getAllEvents: RequestHandler = async (req, res, next) => {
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
export const eventController = {
  createEvent,
  getAllEvents,
};
