<?php
$me=require_user(STAFF);
require __DIR__.'/pro-cms.php';
$adminPages=['categories','tags','users','banners','settings','audit','contacts','backups','subscribers'];
if (in_array($page,$adminPages,true)) require_user(['admin']);
if (in_array($page,['comments','reports','calendar','cms_notices','flags'],true)) require_user(MODERATORS);
$names=['admin'=>'Tổng quan','posts'=>'Bài viết','edit'=>'Soạn bài','media'=>'Thư viện ảnh','categories'=>'Chuyên mục','tags'=>'Thẻ bài viết','users'=>'Tài khoản','comments'=>'Kiểm duyệt bình luận','banners'=>'Quảng cáo','settings'=>'Cấu hình website','audit'=>'Nhật ký hoạt động','reports'=>'Báo cáo lượt đọc','contacts'=>'Liên hệ','backups'=>'Sao lưu và phục hồi','calendar'=>'Lịch xuất bản','cms_notices'=>'Thông báo quản trị','flags'=>'Báo cáo vi phạm','subscribers'=>'Đăng ký nhận bản tin','versions'=>'Lịch sử phiên bản'];
$categories=all('SELECT id,name,parent_id FROM categories ORDER BY name');
$search=mb_substr(get('q'),0,100); $status=get('status'); $category=(int)get('category');
$editor=has($me,MODERATORS);
if (in_array($page,['edit','versions'],true)) {
    $editId=(int)get('id');
    $draft=$editId?selected_post($editId):null;
    if (($editId || $page==='versions') && !$draft) stop(404,'Không tìm thấy bài.');
    if ($draft && !$editor && (int)$draft['author_id']!==(int)$me['id']) stop(403,'Bạn không có quyền xem bài.');
}
if ($page==='reports' && get('export')==='csv') {
    $data=all('SELECT d.day,p.title,d.total FROM daily_views d JOIN posts p ON p.id=d.post_id ORDER BY d.day DESC,p.id DESC');
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="mach-tin-luot-doc.csv"');
    $out=fopen('php://output','wb'); fwrite($out,"\xEF\xBB\xBF");
    fputcsv($out,['Ngày','Bài viết','Lượt đọc'],',','"','');
    foreach($data as $line) {
        if (preg_match('/^\s*[=+\-@]|^[\t\r\n]/u',$line['title'])) $line['title']="'".$line['title'];
        fputcsv($out,$line,',','"','');
    }
    exit;
}
if ($page==='subscribers' && get('export')==='csv') pro_subscribers();
begin_page($names[$page],$page,$me,$error,true); ?>
<div class="cms-heading"><div><span class="kicker">PHÒNG BIÊN TẬP</span><h1><?= e($page==='posts'&&$status==='trash'?'Thùng rác':$names[$page]) ?></h1></div>
<?php if(in_array($page,['admin','posts'],true)): ?><a class="button" href="<?= e(url('edit')) ?>">＋ Soạn bài</a><?php endif; ?>
<?php if($page==='reports'): ?><a class="button" href="<?= e(url('reports',['export'=>'csv'])) ?>">Xuất CSV</a><?php endif; ?>
</div>
<?php
if ($page==='admin' || $page==='reports') {
    require __DIR__.'/dashboard.php';
    if ($editor) pro_metrics();
} elseif ($page==='calendar') pro_calendar();
elseif ($page==='cms_notices') pro_notices($me,true);
elseif ($page==='flags') pro_flags_page();
elseif ($page==='subscribers') pro_subscribers();
elseif ($page==='versions') pro_versions_page($me,$draft);
elseif ($page==='posts' || $page==='edit') require __DIR__.'/posts.php';
elseif ($page==='media') require __DIR__.'/media.php';
else require __DIR__.'/manage.php';
end_page();
