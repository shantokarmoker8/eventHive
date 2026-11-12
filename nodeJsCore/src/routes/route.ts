import { IncomingMessage, Server, ServerResponse } from "http";

const routeHandler = (req: IncomingMessage, res: ServerResponse) => {
  const url = req.url;
  const method = req.method;

  if (url === "/" && method === "GET") {
    // console.log("this is root route");

    res.writeHead(200, { "Content-Type": "application/json" });
    res.end(JSON.stringify({ message: "this is root router" }));
  } else if (url?.startsWith("/product")) {
    res.writeHead(200, { "Content-Type": "application/json" });
    res.end(JSON.stringify({ message: "this is product router" }));
  } else {
    // console.log("not define");
    res.writeHead(200, { "Content-Type": "application/json" });
    res.end(JSON.stringify({ message: "this is root router" }));
  }
};
export default routeHandler;
