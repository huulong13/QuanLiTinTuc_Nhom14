<section class="narrow site-info"><h1><?= e($pages[$page]) ?></h1>
<?php if($page==='about'): ?>
<p><?= e(settings()['brand']) ?> là website thực hành quản lý tin tức và biên tập. Các chuyên mục chính gồm Công nghệ, Đời sống và Học tập.</p>
<h2>Nội dung và hình ảnh</h2><p>Bài minh họa được đánh dấu “Bài mẫu”. Ảnh dùng để minh họa chủ đề. Trang web phục vụ mục đích học tập và trình diễn.</p>
<?php elseif($page==='terms'): ?>
<p>Khi đăng bình luận hoặc gửi nội dung, hãy tôn trọng người khác, quyền tác giả và quyền riêng tư. Tòa soạn có thể ẩn bình luận vi phạm hoặc không phù hợp với chủ đề.</p>
<h2>Sử dụng lại nội dung</h2><p>Kiểm tra nguồn ảnh và quyền sử dụng trước khi đăng lại. Người dùng chịu trách nhiệm đối với nội dung do mình gửi.</p>
<?php else: ?>
<p>Website lưu tên, email và mật khẩu đã băm để vận hành tài khoản. Cookie phiên giữ đăng nhập, bảo vệ biểu mẫu; một cookie ngẫu nhiên giúp giới hạn lượt đọc và lượt xem lặp lại của khách trong 30 phút. Khi đăng nhập, giới hạn được áp dụng theo tài khoản.</p>
<h2>Tương tác và liên hệ</h2><p>Bình luận đã duyệt có thể hiển thị cùng tên tài khoản. Danh sách đã lưu, lịch sử đọc, chuyên mục theo dõi và trạng thái thông báo thuộc tài khoản của bạn. Bạn có thể hủy đăng ký tại mục Nhận bản tin. Báo cáo vi phạm được chuyển đến nhóm kiểm duyệt. Nội dung góp ý dùng để xử lý và phản hồi, còn chế độ màu được lưu trong trình duyệt.</p>
<h2>Dịch vụ bên ngoài</h2><p>Khi mở một liên kết chia sẻ hoặc mạng xã hội, dịch vụ đích xử lý dữ liệu theo chính sách riêng.</p>
<?php endif; ?><p><a href="<?= e(url('contact')) ?>">Góp ý và liên hệ →</a></p></section>
