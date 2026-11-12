import { IncomingMessage, Server, ServerResponse } from "http";
import productController from "../controllers/product.controller";

const routeHandler = (req: IncomingMessage, res: ServerResponse) => {
  const url = req.url;
  const method = req.method;

  if (url === "/" && method === "GET") {
    // console.log("this is root route");

    res.writeHead(200, { "Content-Type": "application/json" });
    res.end(JSON.stringify({ message: "this is root router" }));
  } else if (url?.startsWith("/product")) {
    productController(req, res);
  } else {
    // console.log("not define");
    res.writeHead(200, { "Content-Type": "application/json" });
    res.end(JSON.stringify({ message: "this is root router" }));
  }
};
export default routeHandler;
