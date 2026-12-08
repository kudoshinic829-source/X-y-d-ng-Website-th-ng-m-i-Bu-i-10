DỰ ÁN SMART HOME MVC - KẾT HỢP BUỔI 1 + BUỔI 2 + BUỔI 3

Yêu cầu:
- PHP 8.1+, MySQL, Apache (XAMPP)
- Bật extension: gd, fileinfo, pdo_mysql, mbstring
- mod_rewrite và AllowOverride All cho Apache
- Kết nối DB mặc định XAMPP: root, mật khẩu trống

CÀI ĐẶT:
1. Giải nén thư mục SMART_HOME vào C:\xampp\htdocs\
2. Mở phpMyAdmin: http://localhost/phpmyadmin
3. Chọn Import và chạy database/schema.sql (script sẽ tạo DB smart_home_db và các bảng).
4. Mở config/config.php, kiểm tra DB_USER, DB_PASS và BASE_URL.
5. Khởi động Apache và MySQL.
6. Mở http://localhost/SMART_HOME/public/

TÀI KHOẢN MẪU:
- Admin: admin@smarthome.local / admin123
- Staff: staff@smarthome.local / staff123
Mật khẩu đã được hash đúng trong SQL. Nếu đã tạo database trước đó, chạy thêm database/fix_demo_accounts.sql trong phpMyAdmin để cập nhật tài khoản mẫu mà không xóa dữ liệu.

ĐƯỜNG DẪN:
- Trang chủ: /public/
- Đăng ký: /public/auth/register
- Đăng nhập: /public/auth/login
- Hồ sơ: /public/account/profile
- Admin login: /public/admin/auth/login
- Dashboard: /public/admin/dashboard
- Danh mục: /public/admin/category
- Sản phẩm: /public/admin/product
- Người dùng: /public/admin/user

UPLOAD ẢNH:
- Tối đa 8 ảnh/sản phẩm, mỗi ảnh tối đa 2MB.
- Chỉ nhận jpg/jpeg/png/webp, cạnh ngắn tối thiểu 200px, cạnh dài tối đa 5000px.
- Ảnh được xử lý lại bằng GD và lưu JPEG bản chính + thumbnail.
- Ảnh tải lên nằm trong public/uploads/products/ và thumbs/.
- Không đưa ảnh tải lên lên Git; thư mục có .gitkeep.

LƯU Ý:
- Sao lưu CSDL trước khi import lại schema.sql vì các bảng hiện có cùng tên sẽ bị xóa.
- Sau khi thêm sản phẩm, hệ thống chuyển sang trang sửa để tải ảnh.
- Tài khoản đăng ký mới có vai trò customer.
- Chức năng CRUD danh mục/sản phẩm và ảnh theo nội dung Buổi 3.
- Bootstrap dùng CDN nên cần internet để tải giao diện.
- Nếu URL không chạy, kiểm tra mod_rewrite và AllowOverride All trong Apache.


BUOI 8 - DAT HANG VA QUAN LY TON KHO
- Neu cai dat moi: import database/schema.sql.
- Neu dang dung CSDL Buoi 7: import database/buoi_08_orders_inventory.sql mot lan.
- Dang nhap khach hang, them san pham vao gio, bam Tien hanh thanh toan.
- Quan tri > Ton kho de xem ton va nhap them hang.
- Don hang duoc tao trong transaction; stock va sold_count duoc cap nhat khi dat hang thanh cong.

BUOI 9 - QUAN LY DON HANG, THANH TOAN VA GIAO HANG
- Neu dang dung CSDL Buoi 8: import database/buoi_09_orders_payments.sql mot lan.
- Neu cai dat moi tu dau: import database/schema.sql (da bao gom cac bang Buoi 9).
- Khach hang: menu tai khoan > Don hang cua toi; xem chi tiet, theo doi trang thai, huy don khi con cho xac nhan va mo phong thanh toan online.
- Quan tri/nhan vien: Quan tri > Don hang; loc theo ma don, trang thai, ngay; cap nhat trang thai va thong tin don vi van chuyen/ma van don.
- Chi admin duoc huy don da xac nhan va ghi nhan hoan tien.
- Luong trang thai: PENDING -> CONFIRMED -> SHIPPING -> DELIVERED; PENDING/CONFIRMED co the huy theo quyen; khong cho nhay trang thai.
- Thanh toan dung transaction_ref UNIQUE de khong ghi nhan lap giao dich; day la cong thanh toan mo phong, khong phai VNPay/MoMo that.


BUOI 10 - DANH GIA, BAO CAO VA RA SOAT ANH
1. Neu dang dung database Buoi 9, sao luu database smart_home_db truoc.
2. Chon database smart_home_db trong phpMyAdmin va import database/buoi_10_reviews.sql.
3. Dang nhap quan tri, mo admin/report/dashboard, admin/report/imageAudit va admin/customer.
4. Danh gia chi danh cho tai khoan da co don DELIVERED va moi san pham chi danh gia mot lan.
Luu y: Bao cao doanh thu chi tinh don DELIVERED. Ra soat anh doi chieu product_images voi public/uploads/products.
