import { createServer, IncomingMessage, Server, ServerResponse } from "http";

const server: Server = createServer(
  (req: IncomingMessage, res: ServerResponse) => {
    // console.log(req.url);
    // console.log(req.method);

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
  },
);
server.listen(5000, () => {
  console.log("server is running!!");
});
