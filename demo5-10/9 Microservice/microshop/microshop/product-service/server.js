// ===== PRODUCT SERVICE: chỉ lo việc sản phẩm và tồn kho =====
const express = require('express');   // framework web nhỏ gọn để tạo REST API
const app = express();
app.use(express.json());              // tự đọc body JSON của request vào q.body

// "Cơ sở dữ liệu" của riêng service này (lưu trong RAM, mất khi restart).
// Service khác KHÔNG được đọc trực tiếp, chỉ được gọi qua API -> nguyên tắc database-per-service.
const products = [
  { id: 1, name: 'Laptop Dell XPS', price: 25000000, stock: 5 },
  { id: 2, name: 'Chuột Logitech MX', price: 1800000, stock: 20 },
  { id: 3, name: 'Bàn phím cơ Keychron', price: 2500000, stock: 10 },
];

// Quy ước: q = request (yêu cầu), r = response (phản hồi), _ = không dùng đến.

// Kiểm tra sống/chết của service (thường dùng cho giám sát).
app.get('/health', (_, r) => r.json({ service: 'product-service', status: 'UP' }));

// Lấy danh sách tất cả sản phẩm.
app.get('/products', (_, r) => r.json(products));

// Thêm sản phẩm mới (nút "Thêm linh kiện" trên web).
let nextId = 4;                       // id kế tiếp (đã có 3 sản phẩm mẫu)
app.post('/products', (q, r) => {
  const { name, price, stock } = q.body;
  // Kiểm tra dữ liệu đầu vào: thiếu tên hoặc giá <= 0 thì trả 400 (yêu cầu sai).
  if (!name || !(Number(price) > 0)) return r.status(400).json({ error: 'Cần nhập tên và giá hợp lệ' });
  const p = { id: nextId++, name, price: Number(price), stock: Number(stock) || 0 };
  products.push(p);
  r.status(201).json(p);              // 201 = đã tạo thành công
});

// Lấy 1 sản phẩm theo id (":id" là tham số trên đường dẫn).
app.get('/products/:id', (q, r) => {
  const p = products.find(x => x.id == q.params.id);
  p ? r.json(p) : r.status(404).json({ error: 'Không tìm thấy sản phẩm' });
});

// Trừ tồn kho. Đây là API mà ORDER-SERVICE gọi sang khi có người đặt hàng.
app.post('/products/:id/reserve', (q, r) => {
  const p = products.find(x => x.id == q.params.id);
  const qty = Number(q.body.qty) || 1;
  if (!p) return r.status(404).json({ error: 'Không tìm thấy sản phẩm' });
  if (p.stock < qty) return r.status(409).json({ error: 'Không đủ hàng trong kho' }); // 409 = xung đột
  p.stock -= qty;                     // trừ kho
  r.json(p);
});

// Mở cổng 3001 để nhận request.
app.listen(3001, () => console.log('product-service :3001'));
