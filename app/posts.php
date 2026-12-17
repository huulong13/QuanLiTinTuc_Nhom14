<?php if($page==='posts'):
$where=[];$args=[];
if (!$editor) {$where[]='p.author_id=?';$args[]=$me['id'];}
if (isset(STATES[$status])) {$where[]='p.status=?';$args[]=$status;} else $where[]="p.status<>'trash'";
if ($search!=='') {$where[]="p.title LIKE ? ESCAPE '!'";$args[]=like_pattern($search);}
if ($category) {$where[]='p.category_id=?';$args[]=$category;}
$predicate=implode(' AND ',$where);
[$current,$last,$offset,$size]=page_data(count_of("SELECT COUNT(*) FROM posts p WHERE $predicate",$args));
$order=get('sort')==='views'?'p.views DESC':'p.updated_at DESC';
$items=all("SELECT p.id,p.title,p.status,p.featured,p.publish_at,p.views,u.name author,c.name category FROM posts p JOIN users u ON u.id=p.author_id JOIN categories c ON c.id=p.category_id WHERE $predicate ORDER BY $order,p.id DESC LIMIT $size OFFSET $offset",$args); ?>
<form class="filters" method="get"><input type="hidden" name="page" value="posts">
<label>Tiêu đề<input name="q" value="<?= e($search) ?>"></label><label>Trạng thái<select name="status"><option value="">Đang quản lý</option><?php foreach(STATES as $key=>$label): ?><option value="<?= e($key) ?>" <?= $key===$status?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
<label>Chuyên mục<select name="category"><option value="">Tất cả</option><?php opts($categories,$category); ?></select></label>
<label>Sắp xếp<select name="sort"><option value="">Cập nhật mới</option><option value="views" <?= get('sort')==='views'?'selected':'' ?>>Lượt đọc</option></select></label><button>Lọc bài</button></form>
<div id="list-results" tabindex="-1" class="panel table-wrap"><table><thead><tr><th>Bài viết</th><th>Tác giả</th><th>Trạng thái</th><th>Lượt đọc</th><th></th></tr></thead><tbody>
<?php foreach($items as $p): ?><tr><td><strong><?= e($p['title']) ?></strong><small><?= e($p['category']) ?></small></td><td><?= e($p['author']) ?></td><td><span class="pill <?= e($p['status']) ?>"><?= e(STATES[$p['status']]) ?></span></td><td><?= (int)$p['views'] ?></td><td><a href="<?= e(url('edit',['id'=>$p['id']])) ?>">Mở →</a></td></tr><?php endforeach; ?>
</tbody></table><?php if(!$items): ?><p class="empty">Chưa có bài phù hợp bộ lọc.</p><?php endif; ?></div>
<?php pagination('posts',$current,$last,['q'=>$search,'category'=>$category,'status'=>$status,'sort'=>get('sort')]);
else:
  $values=$error && post('action')==='save_post'?$_POST:($draft??[]);
  $isEditable=!$draft||in_array($draft['status'],['draft','pending'],true);
  $coverId=(int)($values['cover']??$values['cover_id']??0);
  $selectedCover=$coverId?row('SELECT * FROM media WHERE id=?',[$coverId]):null;
  $currentVideos=$draft?article_video_ids((int)$draft['id']):[];
  $selectedVideos=$error&&post('action')==='save_post' ? array_map('intval',(array)($_POST['video_ids']??[])) : $currentVideos;
  $selectedTags=$error && post('action')==='save_post'?(array)($_POST['tags']??[]):($draft?array_column(all('SELECT tag_id FROM post_tags WHERE post_id=?',[$draft['id']]),'tag_id'):[]);
?>
<?php if ($draft): ?><div class="actions"><a href="<?= e(url('versions',['id'=>$draft['id']])) ?>">Lịch sử phiên bản</a><span class="pill <?= e($draft['status']) ?>"><?= e(STATES[$draft['status']]) ?></span><?php if($draft['publish_at']): ?><span><?= e(stamp($draft['publish_at'])) ?></span><?php endif; ?><a href="<?= e(url('edit',['id'=>$draft['id'],'preview'=>get('preview')?'':'1'])) ?>"><?= get('preview')?'Về trình soạn':'Xem trước' ?></a><?php if($draft['status']==='published'): ?><a href="<?= e(url('article',['id'=>$draft['id']])) ?>">Mở bài công khai</a><?php endif; ?></div><?php endif; ?>
<?php if ($draft && (get('preview') || !$isEditable)): ?>
<article class="panel article preview"><h2><?= e($draft['title']) ?></h2><p class="standfirst"><?= e($draft['summary']) ?></p><?php cover($draft,'article-photo'); ?><div class="body-text"><?= clean_body($draft['body']) ?></div></article>
<?php else: ?>
<form method="post" id="editor-form" class="editor-grid"><?= csrf() ?><input type="hidden" name="action" value="save_post"><input type="hidden" name="id" value="<?= (int)($draft['id']??0) ?>">
<div class="panel"><label>Tiêu đề<input name="title" maxlength="180" required value="<?= e($values['title']??'') ?>"></label>
<label>Tóm tắt<textarea name="summary" maxlength="400" rows="3" required><?= e($values['summary']??'') ?></textarea></label>
<p id="editor-label"><strong>Nội dung bài viết</strong></p>
<div class="toolbar" aria-label="Định dạng"><button type="button" data-command="bold"><b>B</b></button><button type="button" data-command="italic"><i>I</i></button><button type="button" data-command="formatBlock" data-value="h2">Tiêu đề</button><button type="button" data-command="insertUnorderedList">Danh sách</button><button type="button" data-insert="link">Liên kết</button><button type="button" data-insert="table">Bảng</button><button type="button" data-picker="inline">Chèn ảnh</button></div>
<div class="rich" id="editor" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="editor-label" tabindex="0"><?= clean_body($values['body']??'') ?></div>
<textarea id="editor-body" name="body" hidden><?= e($values['body']??'') ?></textarea></div>
<div class="panel"><label>Chuyên mục<select name="category" required><option value="">Chọn chuyên mục</option><?php opts($categories,(int)(isset($values['category_id'])?$values['category_id']:($values['category']??0))); ?></select></label>
<fieldset><legend>Thẻ</legend><?php foreach(all('SELECT id,name FROM tags ORDER BY name') as $tag): ?><label class="check"><input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" <?= in_array((string)$tag['id'],array_map('strval',$selectedTags),true)?'checked':'' ?>><?= e($tag['name']) ?></label><?php endforeach; ?></fieldset>
<input type="hidden" name="cover" id="cover-id" value="<?= $coverId ?>"><img id="cover-preview" class="library-cover" alt="Ảnh bìa đã chọn" <?= $selectedCover?'src="'.e($selectedCover['path']).'"':'hidden' ?>>
<div class="actions"><button type="button" class="secondary" data-picker="cover">Chọn ảnh bìa</button><button type="button" class="quiet" data-cover-clear>Bỏ ảnh</button></div>
<input type="hidden" name="enable_video_links" value="1"><fieldset class="video-attach"><legend>Video trong bài</legend>
<?php $available=all("SELECT id,title FROM videos WHERE status='published' ORDER BY publish_at DESC,id DESC");
$shown=[];foreach($available as $v): $shown[]=(int)$v['id']; ?>
<label class="check"><input type="checkbox" name="video_ids[]" value="<?= (int)$v['id'] ?>" <?= in_array((int)$v['id'],$selectedVideos,true)?'checked':'' ?>><?= e($v['title']) ?></label>
<?php endforeach; foreach(array_diff($currentVideos,$shown) as $existing): ?><input type="hidden" name="video_ids[]" value="<?= $existing ?>"><?php endforeach; ?>
<?php if(!$available): ?><p class="meta">Chưa có video công khai.</p><?php endif; ?></fieldset>
<?php pro_autosave_panel((int)($draft['id']??0),(int)$me['id']); ?><div class="actions"><button class="secondary" name="intent" value="draft">Lưu nháp</button><button name="intent" value="submit">Gửi duyệt</button></div>
</div></form>
<dialog id="picker"><form method="dialog" class="picker-top"><h2>Chọn ảnh từ thư viện</h2><button class="quiet">Đóng</button></form><label>Tìm ảnh trong thư viện<input type="search" data-picker-query placeholder="Tên, mã ảnh, chuyên mục"></label><p class="meta loading-line" data-picker-status role="status" aria-busy="false"></p><div class="image-grid" data-picker-results>
<?php foreach(all('SELECT m.*,c.name category FROM media m LEFT JOIN categories c ON c.id=m.category_id WHERE NOT EXISTS(SELECT 1 FROM hidden_media h WHERE h.media_id=m.id) ORDER BY m.id DESC LIMIT 60') as $photo): ?><button type="button" class="asset" data-image="<?= e($photo['path']) ?>" data-id="<?= $photo['id'] ?>" data-alt="<?= e($photo['title']) ?>" data-index="<?= e($photo['title'].' '.$photo['category'].' '.$photo['credit']) ?>"><img src="<?= e($photo['path']) ?>" loading="lazy" alt=""><span><?= e($photo['title']) ?></span><small><?= e($photo['category']??'Chưa phân loại') ?></small></button><?php endforeach; ?>
</div></dialog>
<?php endif; ?>
<?php if($draft): ?><div class="panel controls"><h2>Trạng thái biên tập</h2><div class="actions">
<?php if($editor && $draft['status']==='pending'): ?>
<?= quick('workflow',['id'=>$draft['id'],'decision'=>'published'],'Xuất bản') ?>
<form class="inline schedule" method="post"><?= csrf() ?><input type="hidden" name="action" value="workflow"><input type="hidden" name="id" value="<?= $draft['id'] ?>"><input type="hidden" name="decision" value="scheduled"><label>Thời gian đăng<input type="datetime-local" name="publish_at" required></label><button>Hẹn đăng</button></form><?php endif; ?>
<?php if($editor && $draft['status']==='published') echo quick('workflow',['id'=>$draft['id'],'decision'=>'feature'],$draft['featured']?'Bỏ ghim':'Ghim nổi bật'); ?>
<?php if($draft['status']==='trash' || ($draft['status']!=='draft' && ($editor||$draft['status']==='pending'))) echo quick('workflow',['id'=>$draft['id'],'decision'=>'draft'],$draft['status']==='trash'?'Khôi phục về nháp':'Đưa về nháp'); ?>
<?php if($draft['status']!=='trash' && ($editor||$draft['status']==='draft')) echo quick('workflow',['id'=>$draft['id'],'decision'=>'trash'],'Đưa vào thùng rác','danger','Bài sẽ được chuyển vào thùng rác. Tiếp tục?'); ?>
</div></div><?php endif; endif; ?>
