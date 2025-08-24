# RESTful PHP API (thuần) + MySQL + Axios + Bootstrap

Ứng dụng CRUD quản lý Person (tên, giới tính, ngày sinh) với API PHP thuần, MySQL làm DB, frontend dùng Axios và Bootstrap.

## Công nghệ
- **Backend**: PHP 8+, MySQL (mysqli), mô hình đơn giản `Controller` → `Service` → `Model`
- **Frontend**: HTML + Bootstrap 5, ES Module, Axios

## Cấu trúc thư mục chính

### Frontend Files
- `index.php`: Giao diện web (Bootstrap) và mount JS
- `index.js`: Khởi tạo UI, gắn Axios vào `window`
- `InitTableAndPagination.js`: Render bảng, phân trang, tính tổng trang
- `FormHandler.js`: Bắt sự kiện form, gọi API tạo/sửa/xoá
- `service.js`: Khai báo `API_BASE` và các URL endpoint

### Backend Files
- `api.php`: Router RESTful và khởi tạo Controller + DB
- `Controller.php`: Nhận request, trả JSON + HTTP status
- `Service.php`: Nghiệp vụ Person
- `Model.php`: Entity + CRUD với `mysqli`
- `UserModel.php`: Model cho User (nếu cần)

### Configuration Files
- `env.example`: Template cấu hình môi trường (database, app settings)
- `README.md`: Tài liệu hướng dẫn chi tiết

## Yêu cầu hệ thống
- PHP 8.1+ (XAMPP, WAMP hoặc PHP built-in server)
- MySQL 5.7+/8+
- Trình duyệt hiện đại (module JS), internet để tải Bootstrap/Axios CDN

## Cài đặt nhanh (XAMPP trên Windows)
1) Sao chép thư mục dự án vào `htdocs`, ví dụ: `C:\xampp\htdocs\php-api`
2) Tạo database và bảng:

```sql
CREATE DATABASE IF NOT EXISTS php_learning CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_learning;

CREATE TABLE IF NOT EXISTS person (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  gender TINYINT(1) NOT NULL, -- 1: Male, 0: Female
  dob DATE NOT NULL
);
```

3) Cấu hình kết nối DB:

**Cách 1: Sửa trực tiếp trong `api.php`**
```php
new Mysqli(
    'host',    // host
    'user',         // user
    'password',  // password
    'database', // database
    'port'          // port
)
```

**Cách 2: Sử dụng Environment Variables (Khuyến nghị)**
- Copy `env.example` thành `env`
- Sửa thông tin database trong file `env`
- Cấu hình sẽ được load tự động

4) Khởi động Apache và MySQL trong XAMPP
5) Mở trình duyệt: `http://localhost/php-api/index.php`
6) **Lưu ý**: File `env` chứa thông tin nhạy cảm, không commit vào git

## Cách chạy frontend
- Giao diện có form tạo/sửa Person, bảng hiển thị danh sách và thanh phân trang.
- Thanh trượt "Limit row on page" thay đổi số dòng mỗi trang; UI sẽ nạp lại dữ liệu.

## Base URL API
- `http://localhost/api.php?path=persons`
- Tất cả response trả về `application/json; charset=utf-8`

## Endpoints
- **List persons**
  - Method: `GET`
  - URL: `/persons?page=1&limit=10`
  - Ví dụ: `http://localhost/api.php?path=persons&page=1&limit=10`
  - 200 OK: `[{ id, name, gender, dob }, ...]` (gender trả về chuỗi "Male"/"Female")

- **Get person by ID**
  - Method: `GET`
  - URL: `/persons/{id}`
  - Ví dụ: `http://localhost/api.php?path=persons/5`
  - 200 OK: `{ id, name, gender, dob }` hoặc `null` nếu không có

- **Create person**
  - Method: `POST`
  - URL: `/persons`
  - Body (JSON):
    ```json
    { "name": "John", "gender": "Male", "dob": "2000-01-01" }
    ```
  - 201 Created: `{ id, name, gender, dob }`
  - Lưu ý: `gender` chấp nhận `"Male"/"Female"` hoặc `1/0`. `dob` định dạng `YYYY-MM-DD`.

- **Update person**
  - Method: `PUT`
  - URL: `/persons/{id}`
  - Body (JSON): giống Create
  - 200 OK: `{ id, name, gender, dob }`

- **Delete person**
  - Method: `DELETE`
  - URL: `/persons/{id}`
  - 200 OK: `{ "success": true }`

- **Count total pages**
  - Method: `GET`
  - URL: `/persons/count?limit=10`
  - Ví dụ: `http://localhost/api.php?path=persons/count&limit=10`
  - 200 OK: `number` (tổng số trang = ceil(totalPersons/limit))

## Ví dụ cURL
```bash
# List
curl "http://localhost/api.php?path=persons&page=1&limit=5"

# Get by ID
curl "http://localhost/api.php?path=persons/1"

# Create
curl -X POST "http://localhost/api.php?path=persons" \
  -H "Content-Type: application/json" \
  -d '{"name":"Jane","gender":"Female","dob":"1998-05-20"}'

# Update
curl -X PUT "http://localhost/api.php?path=persons/1" \
  -H "Content-Type: application/json" \
  -d '{"name":"Jane A.","gender":"Female","dob":"1998-05-20"}'

# Delete
curl -X DELETE "http://localhost/api.php?path=persons/1"

# Count pages
curl "http://localhost/api.php?path=persons/count&limit=10"
```

## Lưu ý quan trọng
- **Định dạng ngày**: `YYYY-MM-DD` (ví dụ `2000-01-01`)
- **Giới tính**: client gửi `"Male"`/`"Female"` hoặc `1`/`0`. Server lưu `1` là Male, `0` là Female; response trả chuỗi.
- **Validation**: Tên không được rỗng; ID phải > 0; sai định dạng sẽ trả 400/500 kèm `{ error }`.
- **Thông số DB**: Sửa thông tin kết nối trong `api.php` hoặc sử dụng file `env` cho phù hợp môi trường.
- **CORS**: Dự án chạy cùng origin (`localhost`), nếu tách frontend/backend khác domain cần bổ sung header CORS.
- **Route API**: Sửa đường dẫn sao cho phù hợp với file path của bạn

## Troubleshooting
- 404 Not Found: Kiểm tra tham số `path=persons` trong URL.
- 500 Internal Server Error: Kiểm tra kết nối DB, đúng database/table và quyền user.
- Không thay đổi page size: Đảm bảo gọi endpoint `count` với query `limit` như tài liệu.

## Bảo trì/mở rộng
- ✅ **Đã hoàn thành**: Tách cấu hình DB ra file `env` (environment variables)
- Bổ sung middleware auth/CSRF nếu cần.
- Thêm unit test cho `Service` và integration test cho `api.php`.



