# Giọng đọc dự phòng trên localhost

Mạch Tin dùng Piper 1.9.0 và giọng tiếng Việt `vi_VN-vais1000-medium`. 
Trình duyệt chỉ gọi dịch vụ cục bộ khi thiếu giọng Việt hoặc phát giọng trình duyệt thất bại.
PHP đọc từng đoạn từ bài đã xuất bản. Các đoạn âm thanh được lưu đệm trong `tools/speech-cache`.
Apache chặn truy cập trực tiếp vào `tools`.

- [Piper 1.9.0 và mã nguồn GPL-3.0](https://github.com/OHF-Voice/piper1-gpl/tree/v1.9.0)
- [Thẻ mô hình VAIS-1000](https://huggingface.co/rhasspy/piper-voices/blob/main/vi/vi_VN/vais1000/medium/MODEL_CARD). Bộ dữ liệu Voice AI System VAIS-1000 được ghi nhận theo [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/).
- [Python cục bộ cho Windows](https://github.com/astral-sh/python-build-standalone). Giấy phép các thư viện nằm trong các thư mục thông tin gói tương ứng.

Phần chạy dự phòng cần Windows 64 bit, quyền ghi thư mục bộ đệm và PHP cho phép chạy `proc_open`.

