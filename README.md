# TOOLHUB  
Dự án gồm:
- Laravel 10 (Backend API + Serve SPA)
- Vue 3 + Vite (Frontend, build vào `public/dist`)
- Docker (PHP-FPM + Nginx + MySQL)
  
Cấu trúc 1 cấp, dễ triển khai, dễ bảo trì.

---

# 🚀 1. YÊU CẦU MÔI TRƯỜNG
- Docker & Docker Compose
- Composer (chỉ lần đầu)
- Node.js >= 18 (cho frontend build)

---

# 🛠 2. CÀI ĐẶT DỰ ÁN (sau khi clone)

## 2.1 Cài Laravel (nếu chưa có vendor)
> Chạy trong thư mục gốc dự án (TOOLHUB)

```bash
composer install
Nếu chưa có .env:

bash
Copy code
cp .env.example .env
Cập nhật cấu hình DB:

ini
Copy code
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=toolhub
DB_USERNAME=root
DB_PASSWORD=root
🐳 3. CHẠY DOCKER
bash
Copy code
docker-compose build
docker-compose up -d
Kiểm tra container:

bash
Copy code
docker ps
Phải thấy:

toolhub_php

toolhub_nginx

toolhub_mysql

🔧 4. TẠO KEY & MIGRATION CHO LARAVEL
Vào container PHP:

bash
Copy code
docker exec -it toolhub_php bash
Trong container:

bash
Copy code
php artisan key:generate
php artisan migrate
🎨 5. CÀI FRONTEND (Vue 3)
bash
Copy code
cd frontend
npm install
npm run build
Sau khi build, Vite sẽ tự export vào:

arduino
Copy code
public/dist
Nginx sẽ serve SPA tự động.

🌐 6. TRUY CẬP ỨNG DỤNG
Backend + SPA:
http://localhost:8080

🧪 7. TEST API
Ví dụ route API mẫu:

bash
Copy code
GET  http://localhost:8080/api/users
POST http://localhost:8080/api/users
🗂 8. CẤU TRÚC DỰ ÁN
pgsql
Copy code
TOOLHUB/
 ├── app/
 ├── bootstrap/
 ├── config/
 ├── database/
 ├── public/
 │    └── dist/     ← SPA build xuất vào đây
 ├── resources/
 ├── routes/
 ├── storage/
 ├── vendor/
 │
 ├── frontend/      ← Vue 3
 │    ├── src/
 │    ├── index.html
 │    └── vite.config.js
 │
 ├── docker/
 │    └── nginx/default.conf
 │
 ├── Dockerfile
 ├── docker-compose.yml
 ├── composer.json
 └── README.md
🧹 9. DỌN DẸP / RESET DOCKER
bash
Copy code
docker-compose down
docker system prune -f
❤️ 10. ĐÓNG GÓP
Pull request hoặc issue đều được chào đón.

