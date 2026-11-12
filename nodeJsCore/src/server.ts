import { createServer, IncomingMessage, Server, ServerResponse } from "http";
import routeHandler from "./routes/route";

const server: Server = createServer(
  (req: IncomingMessage, res: ServerResponse) => {
    // console.log(req.url);
    // console.log(req.method);
    //?route hander
    routeHandler(req, res);
  },
);
server.listen(5000, () => {
  console.log("server is running!!");
});
