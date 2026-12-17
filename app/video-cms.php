<?php
function video_cms(string $page,array $me,string $error): void {
    $editor=has($me,MODERATORS);
    if(in_array($page,['video_comments','video_stats'],true)) require_user(MODERATORS);
    $labels=['videos'=>'Quản lý Video','video_edit'=>'Biên tập video','video_comments'=>'Bình luận video','video_stats'=>'Thống kê video'];
    $item=null;
    if($page==='video_edit'&&($id=(int)get('id'))){
        $item=video_row($id);
        if(!$item) stop(404,'Không tìm thấy video.');
        if(!video_can_edit($me,$item)) stop(403,'Bạn không có quyền sửa video này.');
    }
    if($page==='video_stats'&&get('export')==='csv') pro_csv(['Ngày','Video','Lượt xem'],
        all('SELECT d.day,v.title,d.total FROM video_daily_views d JOIN videos v ON v.id=d.video_id ORDER BY d.day DESC,v.id DESC'),'machtin-luot-xem-video.csv');
    begin_page($labels[$page],$page,$me,$error,true);
    ?><div class="cms-heading"><div><span class="kicker">PHÒNG BIÊN TẬP</span><h1><?= e($labels[$page]) ?></h1></div>
    <?php if($page==='videos'): ?><a class="button" href="<?= e(url('video_edit')) ?>">＋ Thêm video</a><?php endif; ?>
    <?php if($page==='video_stats'): ?><a class="button" href="<?= e(url('video_stats',['export'=>'csv'])) ?>">Xuất CSV</a><?php endif; ?></div>
    <nav class="tabs video-cms-tabs" aria-label="Công cụ video"><a href="<?= e(url('videos')) ?>">Video</a>
    <a href="<?= e(url('videos',['status'=>'trash'])) ?>">Thùng rác</a>
    <?php if($editor): ?><a href="<?= e(url('video_comments')) ?>">Bình luận</a><a href="<?= e(url('video_stats')) ?>">Thống kê</a><?php endif; ?>
    <a href="<?= e(url('videos',['source'=>'upload'])) ?>">Thư viện video tải lên</a></nav>
    <?php
    if($page==='video_edit') video_edit_form($item,$editor,$error);
    elseif($page==='video_comments') video_manage_comments();
    elseif($page==='video_stats') video_stats();
    else video_manage_list($me,$editor);
    end_page();
}
function video_manage_list(array $user,bool $editor): void {
    $q=mb_substr(get('q'),0,100);$status=get('status');$category=(int)get('category');$uploadOnly=get('source')==='upload';
    $where=[];$args=[];
    if(!$editor){$where[]='v.author_id=?';$args[]=$user['id'];}
    if(isset(STATES[$status])) {$where[]='v.status=?';$args[]=$status;} else $where[]="v.status<>'trash'";
    if($q!==''){$where[]="v.title LIKE ? ESCAPE '!'";$args[]=like_pattern($q);}
    if($category){$where[]='v.category_id=?';$args[]=$category;}
    if($uploadOnly)$where[]="v.source='upload'";
    $predicate=implode(' AND ',$where);
    $total=count_of("SELECT COUNT(*) FROM videos v WHERE $predicate",$args);
    [$current,$last,$offset,$size]=page_data($total);
    $order=get('sort')==='views'?'v.views DESC':'v.updated_at DESC';
    $rows=all("SELECT v.*,c.name category,u.name author FROM videos v JOIN video_categories c ON c.id=v.category_id
        JOIN users u ON u.id=v.author_id WHERE $predicate ORDER BY $order,v.id DESC LIMIT $size OFFSET $offset",$args);
    ?>
    <form method="get" class="filters"><input type="hidden" name="page" value="videos"><?php if($uploadOnly): ?><input type="hidden" name="source" value="upload"><?php endif; ?>
    <label>Tiêu đề<input name="q" value="<?= e($q) ?>" maxlength="100"></label>
    <label>Chuyên mục<select name="category"><option value="">Tất cả</option><?php opts(all('SELECT id,name FROM video_categories ORDER BY id'),$category); ?></select></label>
    <label>Trạng thái<select name="status"><option value="">Đang quản lý</option><?php foreach(STATES as $key=>$label): ?><option value="<?= e($key) ?>" <?= $key===$status?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
    <label>Sắp xếp<select name="sort"><option value="">Cập nhật mới</option><option value="views" <?= get('sort')==='views'?'selected':'' ?>>Lượt xem</option></select></label><button>Lọc video</button></form>
    <?php if($uploadOnly): ?><p class="meta">Đang xem video tải lên · <a href="<?= e(url('videos')) ?>">Tất cả nguồn</a></p><?php endif; ?>
    <div id="list-results" tabindex="-1" class="panel table-wrap"><table><thead><tr><th>Video</th><th>Nguồn</th><th>Trạng thái</th><th>Lượt xem</th><th>Thao tác</th></tr></thead><tbody>
    <?php foreach($rows as $item): ?><tr><td><strong><?= e($item['title']) ?></strong><small><?= e($item['category'].' · '.$item['author']) ?><?= $item['featured']?' · Nổi bật':'' ?></small></td><td><?= $item['source']==='upload'?'Tải lên':'YouTube' ?><small><?= e(video_duration((int)$item['duration'])) ?></small></td>
    <td><span class="pill <?= e($item['status']) ?>"><?= e(STATES[$item['status']]) ?></span><small><?= e(stamp($item['publish_at'])) ?></small></td><td><?= number_format((int)$item['views']) ?></td><td><a href="<?= e(url('video_edit',['id'=>$item['id']])) ?>">Mở →</a></td></tr><?php endforeach; ?>
    </tbody></table><?php if(!$rows): ?><p class="empty">Chưa có video phù hợp bộ lọc.</p><?php endif; ?></div>
    <?php pagination('videos',$current,$last,['q'=>$q,'category'=>$category,'status'=>$status,'sort'=>get('sort'),'source'=>$uploadOnly?'upload':null]);
}
function video_edit_form(?array $item,bool $editor,string $error): void {
    $editable=!$item||in_array($item['status'],['draft','pending'],true);
    $values=$error&&post('action')==='video_save'?$_POST:($item??[]);
    $currentSource=$values['source']??'upload';$selected=(int)($values['thumbnail']??$values['thumbnail_id']??0);
    $poster=$item?video_poster($item):null;
    ?>
    <?php if($item): ?><div class="actions"><span class="pill <?= e($item['status']) ?>"><?= e(STATES[$item['status']]) ?></span>
    <a href="<?= e(url('video_edit',['id'=>$item['id'],'preview'=>get('preview')?'':'1'])) ?>"><?= get('preview')?'Về biểu mẫu':'Xem trước' ?></a>
    <?php if($item['status']==='published'): ?><a href="<?= e(url('watch',['id'=>$item['id']])) ?>">Mở video công khai</a><?php endif; ?><span class="meta"><?= e(stamp($item['publish_at'])) ?></span></div><?php endif; ?>
    <?php if($item&&(!$editable||get('preview'))): ?><div class="panel video-preview-panel"><h2><?= e($item['title']) ?></h2><?php render_video_player($item,false); ?><p><?= nl2br(e($item['description'])) ?></p></div>
    <?php else: ?>
    <form method="post" enctype="multipart/form-data" class="editor-grid" data-video-form><?= csrf() ?>
    <input type="hidden" name="action" value="video_save"><input type="hidden" name="id" value="<?= (int)($item['id']??0) ?>">
    <div class="panel"><label>Tiêu đề<input name="title" required maxlength="180" value="<?= e($values['title']??'') ?>"></label>
    <label>Mô tả<textarea name="description" rows="6" maxlength="5000" required><?= e($values['description']??'') ?></textarea></label>
    <label>Nguồn video<select name="source"><option value="upload" <?= $currentSource==='upload'?'selected':'' ?>>Tải MP4/WebM</option><option value="youtube" <?= $currentSource==='youtube'?'selected':'' ?>>YouTube</option></select></label>
    <div data-source-option="upload"><label>Tệp MP4 hoặc WebM<input type="file" name="video_file" accept="video/mp4,video/webm"></label>
    <p class="meta">Tối đa 48 MB · PHP: <?= e(ini_get('upload_max_filesize')) ?> mỗi tệp, <?= e(ini_get('post_max_size')) ?> mỗi yêu cầu.
    <?= $item&&$item['source']==='upload'?'Để trống để giữ tệp hiện tại.':'' ?></p>
    <video class="video-form-preview" controls muted preload="metadata" data-local-video-preview hidden></video></div>
    <div data-source-option="youtube"><label>Liên kết YouTube<input type="url" name="youtube_url" value="<?= e($values['youtube_url']??(($item['source']??'')==='youtube'?'https://www.youtube.com/watch?v='.$item['asset']:'')) ?>"></label>
    <p class="meta">Chọn video công khai mà chủ sở hữu cho phép nhúng.</p><label class="check"><input type="checkbox" name="embed_allowed" value="1" <?= (($item['source']??'')==='youtube'||post('embed_allowed')==='1')?'checked':'' ?>>Tôi đã kiểm tra quyền sử dụng và cho phép nhúng</label></div></div>
    <div class="panel"><label>Chuyên mục<select name="category" required><option value="">Chọn chuyên mục</option><?php opts(all('SELECT id,name FROM video_categories ORDER BY id'),(int)($values['category']??$values['category_id']??0)); ?></select></label>
    <label>Thời lượng (giây)<input name="duration" type="number" min="1" max="86400" value="<?= e($values['duration']??'') ?>"></label>
    <p class="meta">Có thể để trống nếu chưa xác định. MP4 có thể đọc từ metadata, còn YouTube có thể nhập thủ công.</p>
    <label>Thumbnail từ thư viện<select name="thumbnail"><option value="">Tự dùng ảnh nguồn YouTube nếu có</option><?php opts(all('SELECT m.id,m.title FROM media m WHERE NOT EXISTS (SELECT 1 FROM hidden_media h WHERE h.media_id=m.id) OR m.id=? ORDER BY m.title',[$selected]),$selected,'title'); ?></select></label>
    <label>Hoặc tải thumbnail JPEG, PNG, WebP<input type="file" name="video_poster" accept="image/jpeg,image/png,image/webp"></label>
    <img class="library-cover" data-poster-preview alt="Xem trước thumbnail" <?= $poster?'src="'.e($poster).'"':'hidden' ?>>
    <div class="actions"><button class="secondary" name="intent" value="draft">Lưu nháp</button><button name="intent" value="submit">Gửi duyệt</button></div></div></form>
    <?php endif;
    if($item): ?><section class="panel controls"><h2>Trạng thái video</h2><div class="actions">
    <?php if($editor&&$item['status']==='pending'): ?><?= quick('video_workflow',['id'=>$item['id'],'decision'=>'published'],'Duyệt và xuất bản') ?>
    <form method="post" class="inline schedule"><?= csrf() ?><input type="hidden" name="action" value="video_workflow"><input type="hidden" name="id" value="<?= $item['id'] ?>"><input type="hidden" name="decision" value="scheduled">
    <label>Giờ xuất bản<input name="publish_at" type="datetime-local" required></label><button>Duyệt và hẹn đăng</button></form><?php endif; ?>
    <?php if($editor&&$item['status']==='published')echo quick('video_workflow',['id'=>$item['id'],'decision'=>'feature'],$item['featured']?'Bỏ nổi bật':'Ghim nổi bật'); ?>
    <?php if($item['status']==='trash'||($item['status']!=='draft'&&($editor||$item['status']==='pending')))echo quick('video_workflow',['id'=>$item['id'],'decision'=>'draft'],$item['status']==='trash'?'Khôi phục về nháp':'Đưa về nháp'); ?>
    <?php if($item['status']!=='trash'&&($editor||$item['status']==='draft'))echo quick('video_workflow',['id'=>$item['id'],'decision'=>'trash'],'Đưa vào thùng rác','danger','Chuyển video vào thùng rác?'); ?>
    </div></section><?php endif;
}
function video_manage_comments(): void {
    $status=get('status');$q=mb_substr(get('q'),0,100);$where=[];$args=[];
    if(in_array($status,['pending','visible','hidden'],true)){$where[]='c.status=?';$args[]=$status;}
    if($q!==''){$where[]="(c.body LIKE ? ESCAPE '!' OR v.title LIKE ? ESCAPE '!')";array_push($args,like_pattern($q),like_pattern($q));}
    $predicate=$where?implode(' AND ',$where):'1=1';
    $from='video_comments c JOIN videos v ON v.id=c.video_id JOIN users u ON u.id=c.user_id';
    [$current,$last,$offset,$size]=page_data(count_of("SELECT COUNT(*) FROM $from WHERE $predicate",$args));
    $rows=all("SELECT c.*,v.title,u.name FROM $from WHERE $predicate ORDER BY c.id DESC LIMIT $size OFFSET $offset",$args);
    ?><form method="get" class="filters"><input type="hidden" name="page" value="video_comments"><label>Tìm kiếm<input name="q" value="<?= e($q) ?>" maxlength="100"></label>
    <label>Trạng thái<select name="status"><option value="">Tất cả</option><?php foreach(['pending'=>'Chờ duyệt','visible'=>'Hiển thị','hidden'=>'Đã ẩn'] as $key=>$label): ?><option value="<?= e($key) ?>" <?= $key===$status?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label><button>Lọc</button></form>
    <div class="panel table-wrap" id="list-results" tabindex="-1"><table><thead><tr><th>Nội dung</th><th>Video</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
    <?php foreach($rows as $item): ?><tr><td><?= e($item['body']) ?><small><?= e($item['name'].' · '.stamp($item['created_at'])) ?></small></td>
    <td><a href="<?= e(url('video_edit',['id'=>$item['video_id']])) ?>"><?= e($item['title']) ?></a></td><td><?= e(['pending'=>'Chờ duyệt','visible'=>'Hiển thị','hidden'=>'Đã ẩn'][$item['status']]) ?></td><td>
    <?= quick('video_moderate',['id'=>$item['id'],'status'=>'visible'],'Duyệt') ?><?= quick('video_moderate',['id'=>$item['id'],'status'=>'hidden'],'Ẩn') ?>
    </td></tr><?php endforeach; ?></tbody></table><?php if(!$rows): ?><p class="empty">Không có bình luận phù hợp.</p><?php endif; ?></div>
    <?php pagination('video_comments',$current,$last,['q'=>$q,'status'=>$status]);
}
function video_stats(): void {
    $q=mb_substr(get('q'),0,100);$args=$q!==''?[like_pattern($q)]:[];
    $where=$q!==''?"WHERE title LIKE ? ESCAPE '!'":'';
    [$current,$last,$offset,$size]=page_data(count_of("SELECT COUNT(*) FROM videos $where",$args));
    $items=all("SELECT id,title,views,status FROM videos $where ORDER BY views DESC,id DESC LIMIT $size OFFSET $offset",$args);
    $today=count_of('SELECT COALESCE(SUM(total),0) FROM video_daily_views WHERE day=CURRENT_DATE');
    $week=count_of('SELECT COALESCE(SUM(total),0) FROM video_daily_views WHERE day>=CURRENT_DATE-INTERVAL 6 DAY');
    ?><div class="metrics"><div class="metric"><small>Lượt xem hôm nay</small><strong><?= number_format($today) ?></strong></div><div class="metric"><small>7 ngày gần đây</small><strong><?= number_format($week) ?></strong></div><div class="metric"><small>Tổng lượt xem</small><strong><?= number_format(count_of('SELECT COALESCE(SUM(views),0) FROM videos')) ?></strong></div></div>
    <form class="filters" method="get"><input type="hidden" name="page" value="video_stats"><label>Tìm video<input name="q" maxlength="100" value="<?= e($q) ?>"></label><button>Tìm</button></form>
    <div class="panel table-wrap" id="list-results" tabindex="-1"><table><thead><tr><th>Video</th><th>Trạng thái</th><th>Lượt xem tích lũy</th></tr></thead><tbody>
    <?php foreach($items as $item): ?><tr><td><a href="<?= e(url('video_edit',['id'=>$item['id']])) ?>"><?= e($item['title']) ?></a></td><td><?= e(STATES[$item['status']]) ?></td><td><?= number_format((int)$item['views']) ?></td></tr><?php endforeach; ?>
    </tbody></table><?php if(!$items): ?><p class="empty">Chưa có video phù hợp.</p><?php endif; ?></div><?php pagination('video_stats',$current,$last,['q'=>$q]);
}
