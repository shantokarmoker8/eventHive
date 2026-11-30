import { NextFunction, Request, RequestHandler, Response } from "express";
import { eventService } from "./event.service";

const createEvent: RequestHandler = async (
  req: Request,
  res: Response,
  next: NextFunction,
) => {
  try {
    console.log("User:", req.user);
    const result = await eventService.createEvent(req.body, req.user.id);

    res.status(201).send({
      success: true,
      message: "Event created successfully",
      data: result,
    });
  } catch (error) {
    console.error("Create Event Error:", error);
    next(error);
  }
};

export const eventController = {
  createEvent,
};
