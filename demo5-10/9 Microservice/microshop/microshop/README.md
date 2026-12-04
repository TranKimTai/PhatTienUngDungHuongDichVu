# MicroShop – Demo kiến trúc Microservice với Docker

## Kiến trúc
```
Trình duyệt ──> API Gateway (nginx :8080)
                  ├─ /api/products ──> product-service (:3001)
                  ├─ /api/users    ──> user-service    (:3002)
                  └─ /api/orders   ──> order-service   (:3003)
                                          ├─ gọi user-service (kiểm tra user)
                                          └─ gọi product-service (trừ tồn kho)
```
- Mỗi service là 1 container độc lập, có dữ liệu riêng, giao tiếp qua REST/HTTP.
- Gateway là điểm vào duy nhất; frontend chỉ biết gateway.

## Chạy
```bash
docker compose up --build
```
Mở http://localhost:8080

## Các kịch bản demo
0. **Thêm dữ liệu**: nút "Thêm linh kiện" gọi product-service, "Thêm người dùng" gọi user-service (độc lập nhau).
1. **Đặt hàng**: chọn user + sản phẩm → Tạo đơn. Order-service gọi 2 service kia; tồn kho giảm.
2. **Cô lập lỗi**: `docker compose stop product-service`
   → badge Product chuyển DOWN, User vẫn UP; đặt hàng báo lỗi 503 nhưng hệ thống không sập.
   Bật lại: `docker compose start product-service`
   docker compose stop user-service
   docker compose start user-service
## thêm sửa chỉ cần biuld lại cái đó thôi
user-service/server.js
docker compose up -d --build user-service

4. **Xem log**: `docker compose logs -f order-service`
5. Test API: `curl http://localhost:8080/api/products`
http://localhost:8080/api/users
http://localhost:8080/api/orders

**Demo 8: Mở rộng một service**
Làm: docker compose up -d --scale user-service=3, rồi docker compose ps
docker compose up -d --scale user-service=1
## Dừng
`docker compose down`


docker stats
