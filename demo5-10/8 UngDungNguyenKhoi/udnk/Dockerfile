# Sử dụng Nginx Alpine làm web server siêu nhẹ
FROM nginx:alpine

# Copy toàn bộ mã nguồn vào thư mục phục vụ mặc định của Nginx
COPY . /usr/share/nginx/html

# Mở cổng 80
EXPOSE 80

# Chạy Nginx
CMD ["nginx", "-g", "daemon off;"]