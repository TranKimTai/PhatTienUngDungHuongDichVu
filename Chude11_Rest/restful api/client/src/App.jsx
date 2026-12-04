import { useState } from "react";
import "./App.css";

const API = "http://localhost:1202/api/products";
// const API = "/api/products"; //docker
const emptyForm = { id: "", name: "", price: "", stock: "" };

export default function App() {
  const [products, setProducts] = useState([]);
  const [form, setForm] = useState(emptyForm);
  const [log, setLog] = useState(null);
  const [message, setMessage] = useState("");
  const [loading, setLoading] = useState(false);

  // Gửi request
  async function sendRequest(method, url, body, showLog = true) {
    const options = { method };
    if (body !== undefined) {
      options.headers = { "Content-Type": "application/json" };
      options.body = JSON.stringify(body);
    }

    const response = await fetch(url, options);
    const raw = await response.text(); // DELETE 204
    let data = null;
    if (raw) {
      try {
        data = JSON.parse(raw);
      } catch {
        data = raw;
      }
    }

    if (showLog) {
      setLog({ method, url, request: body ?? null, status: response.status, response: data });
    }
    return { ok: response.ok, data };
  }

  function chooseProduct(product) {
    setForm({
      id: String(product.id),
      name: product.name,
      price: String(product.price),
      stock: String(product.stock),
    });
    setMessage("");
  }


  async function handleAction(action) {
    setMessage("");

    let method = action;
    let url = API;
    let body;

    // lay id khi PUT và DELETE
    const needsId = ["PUT", "DELETE"].includes(action);

    if (needsId) {
      const id = Number(form.id);

      if (!form.id || !Number.isSafeInteger(id) || id <= 0) {
        setMessage("Vui lòng chọn sản phẩm trong bảng trước.");
        return;
      }

      url += `/${id}`;
    }

    // GET ALL
    if (action === "GET_ALL") {
      method = "GET";
    }

    // Kiểm tra dữ liệu khi thêm hoặc sửa
    if (action === "POST" || action === "PUT") {
      const price = Number(form.price);
      const stock = Number(form.stock);

      if (
        !form.name.trim() ||
        form.price === "" ||
        form.stock === "" ||
        !Number.isInteger(price) ||
        price < 0 ||
        !Number.isInteger(stock) ||
        stock < 0
      ) {
        setMessage("Nhập tên, giá và số lượng hợp lệ.");
        return;
      }

      body = {
        name: form.name.trim(),
        price,
        stock
      };
    }

    if (
      action === "DELETE" &&
      !window.confirm(`Xóa sản phẩm ID ${form.id}?`)
    ) {
      return;
    }

    setLoading(true);

    try {
      const result = await sendRequest(method, url, body);

      // GET ALL
      if (action === "GET_ALL") {
        setProducts(
          result.ok && Array.isArray(result.data)
            ? result.data
            : []
        );
      }

      // POST, PUT, DELETE
      else if (
        result.ok &&
        ["POST", "PUT", "DELETE"].includes(action)
      ) {
        setProducts([]);
        setMessage("Thao tác thành công.");

        if (action === "POST" || action === "DELETE") {
          setForm(emptyForm);
        }
      }

    } catch (error) {
      setMessage("Không thể gọi API: " + error.message);
    } finally {
      setLoading(false);
    }
  }

  return (
    <main className="container">
      <header>
        <h1>Cửa hàng</h1>
      </header>

      <section className="panel">
        <h2>Nhập thông tin sản phẩm</h2>
        <div className="fields">
          {/* <label>
            ID
            <input type="number" value={form.id} placeholder="ID"/> </label> */}
          <label>Tên sản phẩm <input placeholder="Máy tính" value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} /></label>
          <label>Giá (VNĐ) <input type="number" min="0" placeholder="1xxx vnd" value={form.price} onChange={(e) => setForm({ ...form, price: e.target.value })} /></label>
          <label>Số lượng <input type="number" min="0" placeholder="0" value={form.stock} onChange={(e) => setForm({ ...form, stock: e.target.value })} /></label>
        </div>
        <div className="actions">
          <button disabled={loading} onClick={() => handleAction("GET_ALL")}>Xem tất cả</button>
          <button disabled={loading} onClick={() => handleAction("POST")}>Thêm</button>
          <button disabled={loading} onClick={() => handleAction("PUT")}>Sửa</button>
          {/* <button disabled={loading} onClick={() => handleAction("PATCH")}>PATCH giá</button> */}
          <button disabled={loading} className="danger" onClick={() => handleAction("DELETE")}>Xóa</button>
        </div>
        {message && <p className="error">{message}</p>}
      </section>

      <section className="panel">
        <h2>Danh sách sản phẩm</h2>
        <div className="table-scroll">
          <table>
            <thead><tr><th>Tên</th><th>Giá (VNĐ)</th><th>Tồn kho</th><th></th></tr></thead>
            <tbody>
              {products.map((product) => (
                <tr key={product.id}>
                  {/* <td>{product.id}</td> */}
                  <td>{product.name}</td>
                  <td>{Number(product.price).toLocaleString("vi-VN")}</td>
                  <td>{product.stock}</td>
                  <td><button className="small" onClick={() => chooseProduct(product)}>Sửa/Xóa</button></td>
                </tr>
              ))}
              {products.length === 0 && <tr><td colSpan="5">Sản phẩm chưa hiện</td></tr>}
            </tbody>
          </table>
        </div>
      </section>

      <section className="panel">
        <h2>HTTP Request / Response</h2>
        {log ? (
          <div className="http-log">
            <div>
              <h3>Request</h3>
              <p><strong>{log.method}</strong> {log.url}</p>
              <pre>{log.request ? JSON.stringify(log.request, null, 2) : "(Không có Request Body)"}</pre>
            </div>
            <div>
              <h3>Response — HTTP {log.status}</h3>
              <pre>{log.response === null ? "(Không có Response Body)" : JSON.stringify(log.response, null, 2)}</pre>
            </div>
          </div>
        ) : <p>Nhấn một nút API để xem Request và Response.</p>}
      </section>
    </main>
  );
}
