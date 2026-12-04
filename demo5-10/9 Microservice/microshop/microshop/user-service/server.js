// ===== USER SERVICE: chỉ lo việc người dùng =====
const express = require('express');
const app = express();
app.use(express.json());              // đọc body JSON

// Dữ liệu riêng của user-service (lưu trong RAM).
const users = [
  { id: 1, name: 'Nguyễn Văn A', email: 'a@example.com' },
    { id: 2, name: 'Trần Thị B', email: 'b@example.com' },
];

// Kiểm tra service còn sống.
app.get('/health', (_, r) => r.json({ service: 'user-service', status: 'UP' }));

// Lấy danh sách người dùng.
app.get('/users', (_, r) => r.json(users));

// Thêm người dùng mới (nút "Thêm người dùng" trên web).
let nextId = 3;                       // đã có 2 người dùng mẫu
app.post('/users', (q, r) => {
  const { name, email } = q.body;
  if (!name || !email) return r.status(400).json({ error: 'Cần nhập tên và email' });
  const u = { id: nextId++, name, email }; // tạo người dùng mới, lấy id + 1 cho người tt
  users.push(u); // Đẩy đối tượng u vừa tạo vào cuối mảng users
  r.status(201).json(u);
});

// Lấy 1 người dùng theo id. ORDER-SERVICE gọi API này để kiểm tra user có tồn tại không.
app.get('/users/:id', (q, r) => {
  const u = users.find(x => x.id == q.params.id);
  u ? r.json(u) : r.status(404).json({ error: 'Không tìm thấy người dùng' });
});

app.listen(3002, () => console.log('user-service :3002'));
