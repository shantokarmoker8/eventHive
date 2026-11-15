import type { IncomingMessage, ServerResponse } from "http";
import { productService } from "../service/product.service";
import type { IProduct } from "../types/product";
import { bodyParser } from "../utils/parseBody";

const productController = async (req: IncomingMessage, res: ServerResponse) => {
  const url = req.url;
  const method = req.method;
  //  console.log(url);  -> /product/1 []
  const urlPrams = url?.split("/");
  // console.log(urlPrams);
  const id = urlPrams && urlPrams[1] === "product" ? Number(urlPrams[2]) : null;
  console.log(id);

  //*========== Get All Product==============

  if (url === "/product" && method === "GET") {
    // const products = [
    //   {
    //     id: 1,
    //     name: "product-1",
    //     price: 20,
    //   },
    //   {
    //     id: 2,
    //     name: "product-2",
    //     price: 30,
    //   },
    // ];

    const products = productService();

    res.writeHead(200, { "Content-Type": "application/json" });
    res.end(
      JSON.stringify({
        message: "this is products retrived success",
        data: products,
      }),
    );
  } else if (method === "GET" && id !== null) {
    const products = productService();
    const product = products.find((p: IProduct) => p.id === id);
    res.writeHead(200, { "Content-Type": "application/json" });
    res.end(
      JSON.stringify({
        message: "this is products retrived success",
        data: product,
      }),
    );
  } else if (method === "POST" && url === "/products") {
    const body = await bodyParser(req);
    console.log(body);
    res.writeHead(201, { "Content-Type": "application/json" });
    res.end(
      JSON.stringify({
        message: "this is products created success",
        //  data: product,
      }),
    );
  }
};

export default productController;
