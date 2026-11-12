import type { IncomingMessage, ServerResponse } from "http";

const productController = (req: IncomingMessage, res: ServerResponse) => {
  const url = req.url;
  const method = req.method;

  if (url === "/product" && method === "GET") {
    const products = [
      {
        id: 1,
        name: "product-1",
        price: 20,
      },
      {
        id: 2,
        name: "product-2",
        price: 30,
      },
    ];

    res.writeHead(200, { "Content-Type": "application/json" });
    res.end(
      JSON.stringify({
        message: "this is products retrived success",
        data: products,
      }),
    );
  }
};

export default productController;
