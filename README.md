# Mạch Tin — Hệ thống quản lý tin tức và Blog Multi-author

**Đồ án 4 · Nhóm 14**

Mạch Tin là website báo điện tử viết bằng PHP thuần và MySQL, chạy trên WampServer. Hệ thống cho phép nhiều tác giả cùng viết bài, biên tập viên và quản trị viên duyệt, hẹn giờ xuất bản; độc giả đọc tin, tìm kiếm, bình luận, lưu bài và theo dõi chuyên mục.

![Trang nhất Mạch Tin](docs/screenshots/home.png)

**Bản chạy online (V3 Final):** https://machtin.tail4eac10.ts.net — HTTPS, đường dẫn rút gọn như `/id-4`, `/chuyen-muc/id-3`, `/video/id-8`. Tài khoản trên bản online dùng mật khẩu riêng do nhóm quản lý (khác mật khẩu demo bên dưới).

## Thành viên nhóm

| Họ và tên |
| --- |
| Nguyễn Hữu Long |
| Huỳnh Tuấn Khang |
| Hồ Đức Mạnh |

## Chức năng chính

**Độc giả**
- Trang nhất kiểu báo điện tử: tin nổi bật, tin mới, đọc nhiều, thanh tin nóng, chủ đề nóng.
- Xem tin theo chuyên mục, thẻ (tag); trang "Khám phá tin tức" lọc theo từ khóa, chuyên mục, thẻ, thời gian, sắp xếp.
- Tìm kiếm tiếng Việt có/không dấu, gợi ý khi gõ.
- Đăng ký, đăng nhập, quên/đặt lại mật khẩu, hồ sơ cá nhân và ảnh đại diện.
- Bình luận, thả cảm xúc, lưu bài, lịch sử đọc, theo dõi chuyên mục/tác giả, nhận thông báo.
- Mục Video: xem video, bình luận, lưu video.
- Nghe đọc bài viết (giọng trình duyệt, có giọng đọc dự phòng chạy cục bộ).
- Giao diện sáng/tối, trang Giới thiệu, Liên hệ, Điều khoản, đăng ký nhận bản tin.

**Tác giả / Biên tập viên / Quản trị viên (trang quản trị)**
- Bảng điều khiển thống kê lượt đọc, biểu đồ.
- Soạn bài bằng TinyMCE, tự lưu nháp, lịch sử phiên bản, hẹn giờ xuất bản, lịch đăng bài.
- Quy trình biên tập nhiều tác giả: tác giả viết — biên tập/duyệt — xuất bản.
- Quản lý chuyên mục, thẻ, thư viện ảnh, banner quảng cáo, video.
- Quản lý bình luận, báo cáo vi phạm, liên hệ, người đăng ký bản tin.
- Quản lý người dùng và phân quyền (admin, editor, author, reader), đặt lại mật khẩu.
- Nhật ký hoạt động (audit log), cài đặt website, sao lưu dữ liệu.

## Công nghệ sử dụng

- PHP 8.1+ (PDO MySQL), HTML5, CSS3, JavaScript thuần
- MySQL 8 (bộ mã `utf8mb4`)
- Apache (WampServer 64-bit), `.htaccess` + `mod_rewrite`
- Thư viện kèm sẵn: TinyMCE (trình soạn thảo), Chart.js (biểu đồ), font Be Vietnam Pro và Noto Serif
- Giọng đọc dự phòng: Piper TTS + giọng `vi_VN-vais1000-medium` (tùy chọn)

## Cấu trúc thư mục

```
Do-an-4-New/
├── index.php               # Điểm vào duy nhất, định tuyến theo ?page=
├── speech-audio.php        # Dịch vụ giọng đọc dự phòng
├── video-file.php          # Phát video đã tải lên
├── config.example.php      # Mẫu cấu hình kết nối MySQL
├── config.pro.php          # Cấu hình thư mục sao lưu
├── .htaccess               # Chặn truy cập thư mục nội bộ, giới hạn tải lên
├── app/                    # Mã nguồn PHP: lõi, xử lý, giao diện, CMS, video
├── assets/                 # CSS, JavaScript, font, ảnh bài viết, thư viện
│   ├── photos/             # Ảnh minh họa theo chuyên mục
│   ├── vendor/             # TinyMCE, Chart.js
│   └── uploads/            # Ảnh do người dùng tải lên
├── database/               # File SQL (machtin-demo.sql là file cần import)
├── storage/videos/         # Video tải lên
├── tools/                  # Hẹn đăng, đặt lại mật khẩu, sao lưu, giọng đọc
├── docs/screenshots/       # Ảnh giao diện dùng trong README
├── HuongDan_Chay_MachTin.txt
└── TaiKhoan_Test.txt
```

## Hướng dẫn cài đặt bằng WampServer

### 1. Chuẩn bị
- WampServer 64-bit (Apache, PHP 8.1 trở lên, MySQL 8).
- Trình duyệt Chrome hoặc Edge.

### 2. Lấy mã nguồn
Tải repository (nút **Code → Download ZIP**) hoặc:

```bash
git clone https://github.com/huulong13/QuanLiTinTuc_Nhom14.git Do-an-4-New
```

Đặt thư mục vào `www` của WampServer với **đúng tên `Do-an-4-New`** (website dùng đường dẫn này cho cookie phiên đăng nhập):

```
C:\wamp64\www\Do-an-4-New\index.php
```

### 3. Khởi động WAMP
- Mở WampServer, đợi biểu tượng chuyển **xanh**.
- Kiểm tra Apache và MySQL 8 đang chạy. Nếu có cả MySQL và MariaDB, dùng **MySQL 8**.

### 4. Import cơ sở dữ liệu
1. Mở `http://localhost/phpmyadmin/` và đăng nhập tài khoản MySQL của máy.
2. Chọn **New (Mới)**, tạo database rỗng tên **`do_an_4_new`**, collation `utf8mb4_unicode_ci`.
3. Chọn database `do_an_4_new` → tab **Import (Nhập)**.
4. Chọn file **`database/machtin-demo.sql`** → **Import**.

> Chỉ import file này **một lần** vào database mới. File đã gồm cấu trúc, các bản nâng cấp và dữ liệu mẫu; không chạy thêm các file `install.sql` / `upgrade-*.sql`.

### 5. Cấu hình kết nối MySQL
Sao chép `config.example.php` thành **`config.local.php`** (cùng thư mục) rồi sửa:

```php
<?php
return [
    'dsn' => 'mysql:host=127.0.0.1;port=3306;dbname=do_an_4_new;charset=utf8mb4',
    'user' => 'root',          // tài khoản MySQL của máy bạn
    'password' => '',          // mật khẩu MySQL (WAMP mặc định để trống)
    'base_url' => 'http://localhost/Do-an-4-New/',
];
```

- MySQL thường dùng cổng `3306`; nếu máy dùng cổng khác (ví dụ `3308`), sửa trong `dsn`.
- `config.local.php` đã được đưa vào `.gitignore`, không đưa lên GitHub.

### 6. Truy cập website

| Trang | Đường dẫn |
| --- | --- |
| Trang chủ | http://localhost/Do-an-4-New/ |
| Trang quản trị | http://localhost/Do-an-4-New/index.php?page=admin |

## Tài khoản thử nghiệm

Dữ liệu mẫu có sẵn các tài khoản sau (xem thêm `TaiKhoan_Test.txt`):

| Vai trò | Email | Mật khẩu |
| --- | --- | --- |
| Quản trị viên | admin@machtin.test | MachTin!2026 |
| Tác giả | author@machtin.test | MachTin!2026 |
| Độc giả | reader@machtin.test | MachTin!2026 |

Ngoài ra còn các tài khoản mẫu `editor@machtin.test` (Biên tập viên), `author2@`, `author3@`, `reader2@`, `reader3@`, `reader4@machtin.test`, dùng chung mật khẩu trên.

Đăng nhập bằng tài khoản Quản trị viên hoặc Tác giả để vào trang quản trị. Đây là tài khoản demo, chỉ dùng trên localhost.

**Dữ liệu mẫu** trong `machtin-demo.sql`: 42 bài viết đã xuất bản thuộc 6 chuyên mục (Công nghệ, Đời sống, Học tập và các chuyên mục con), 13 video, 102 ảnh, bình luận và thống kê lượt đọc. Ảnh nằm trong `assets/photos` và `assets/uploads`, video trong `storage/videos`.

## Tính năng tùy chọn

**Hẹn giờ xuất bản.** Bài hẹn giờ được xuất bản tự động mỗi khi có người truy cập website. Để chạy độc lập, có thể:
- Lập lịch chạy `php tools/publish-due.php` (Task Scheduler của Windows), hoặc
- Bật lịch MySQL: chạy `database/activate-professional-scheduler.sql` và `database/activate-video-scheduler.sql` trong database `do_an_4_new` (cần `event_scheduler=ON`).

**Giọng đọc dự phòng.** Website ưu tiên giọng đọc tiếng Việt có sẵn của trình duyệt. Bộ chạy dự phòng Piper (Python nhúng, thư viện và mô hình giọng nói, khoảng 250 MB) **không đưa lên GitHub** vì dung lượng lớn; thiếu bộ này website vẫn hoạt động bình thường. Để bật, chép thư mục `tools/speech-engine/python`, `tools/speech-engine/packages` và file `vi_VN-vais1000-medium.onnx` từ gói bàn giao của nhóm vào `tools/speech-engine/` (nguồn gốc và giấy phép: xem `tools/speech-engine/README.md`). Cần Windows 64-bit và PHP cho phép `proc_open`.

**Đường dẫn rút gọn (khi triển khai lên máy chủ).** Mặc định website dùng dạng `index.php?page=...` nên chạy ngay trên WAMP. Khi đặt website ở gốc tên miền, thêm `'pretty_urls' => true, 'cookie_path' => '/'` vào `config.local.php` và dùng luật rewrite mẫu trong `docs/deploy/apache-machtin.conf` (`/id-N`, `/chuyen-muc/id-N`, `/video/id-N`, `/video`, `/tim-kiem`, `/dang-nhap`, `/dang-ky`, `/admin`; link cũ chuyển hướng 301).

## Khắc phục sự cố

- Kiểm tra thư mục nằm đúng `C:\wamp64\www\Do-an-4-New` và Apache/MySQL đang chạy.
- Kiểm tra database đã import, thông tin trong `config.local.php` và cổng MySQL.
- Bật PHP extension: `pdo_mysql`, `mbstring`, `gd`, `dom`, `fileinfo`, `iconv`.
- Bật Apache `rewrite_module` và cho phép `.htaccess` (`AllowOverride All`).
- Đảm bảo Apache/PHP có quyền ghi vào `assets/uploads` và `storage/videos`.
- Khởi động lại WAMP sau khi thay đổi cấu hình.

## Hình ảnh giao diện

| Trang nhất | Khám phá tin tức |
| --- | --- |
| ![Trang nhất](docs/screenshots/home.png) | ![Khám phá tin tức](docs/screenshots/search.png) |
| **Video** | **Đăng nhập** |
| ![Video](docs/screenshots/video.png) | ![Đăng nhập](docs/screenshots/login.png) |

---

Đồ án môn học — Nhóm 14. Mã nguồn phục vụ mục đích học tập.
