# Dockerfile: công thức đóng gói service này thành 1 image.

# Image nền có sẵn Node.js 20 (bản alpine rất nhẹ).
FROM node:20-alpine
# Thư mục làm việc bên trong container.
WORKDIR /app
# Chép riêng package.json trước để Docker cache bước cài thư viện (build lần sau nhanh hơn).
COPY package.json .
# Cài thư viện (express), bỏ qua thư viện dev cho nhẹ.
RUN npm install --omit=dev
# Chép mã nguồn của service.
COPY server.js .
# Ghi chú: service lắng nghe cổng 3002.
EXPOSE 3002
# Lệnh chạy khi container khởi động.
CMD ["node","server.js"]
