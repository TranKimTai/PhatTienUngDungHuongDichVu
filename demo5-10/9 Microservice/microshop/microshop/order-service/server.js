// ===== ORDER SERVICE: xử lý đơn hàng, là service duy nhất đi GỌI service khác =====
const express = require('express');
const app = express();
app.use(express.json());

// Địa chỉ 2 service kia. Dùng TÊN SERVICE trong docker-compose làm hostname.
// (có thể ghi đè bằng biến môi trường nếu cần).
const PRODUCT = process.env.PRODUCT_URL || 'http://product-service:3001';
const USER = process.env.USER_URL || 'http://user-service:3002';

const orders = [];                    // dữ liệu đơn hàng của riêng service này
let nextId = 1;

// Hàm tiện ích gọi HTTP sang service khác (fetch có sẵn trong Node 20).
// Timeout 2 giây: nếu service đích tắt/treo thì bỏ cuộc thay vì chờ mãi.
const call = (url, opt = {}) => fetch(url, { ...opt, signal: AbortSignal.timeout(2000) });

app.get('/health', (_, r) => r.json({ service: 'order-service', status: 'UP' }));

// Lấy danh sách đơn hàng.
app.get('/orders', (_, r) => r.json(orders));

// Tạo đơn hàng: phần quan trọng nhất của demo (giao tiếp giữa các service).
app.post('/orders', async (q, r) => {
  const { userId, productId, qty = 1 } = q.body;
  try {
    // BƯỚC 1: hỏi user-service xem người dùng có tồn tại không.
    const u = await call(`${USER}/users/${userId}`);
    if (!u.ok) return r.status(404).json({ error: 'Người dùng không tồn tại' });
    const user = await u.json();

    // BƯỚC 2: nhờ product-service trừ tồn kho.
    const p = await call(`${PRODUCT}/products/${productId}/reserve`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ qty }),
    });
    const product = await p.json();
    if (!p.ok) return r.status(p.status).json(product);   // vd: hết hàng -> chuyển lỗi về cho client

    // BƯỚC 3: cả 2 bước thành công -> lưu đơn hàng.
    const order = {
      id: nextId++, user: user.name, product: product.name, qty,
      total: product.price * qty, createdAt: new Date().toISOString(),
    };
    orders.push(order);
    r.status(201).json(order);
  } catch (e) {
    // Rơi vào đây khi gọi sang service đang bị TẮT (hết timeout hoặc không kết nối được).
    // Order-service vẫn sống và trả 503 thay vì sập theo -> cô lập lỗi.
    r.status(503).json({ error: 'Một service phụ thuộc đang không hoạt động (' + e.name + ')' });
  }
});

app.listen(3003, () => console.log('order-service :3003'));
