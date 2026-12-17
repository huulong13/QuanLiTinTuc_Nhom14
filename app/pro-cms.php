<?php
function pro_metrics(): void {
    $period=get('period');
    $config=match($period){
        'week'=>['monday this week','-9 weeks','+1 week',10,'%x-W%v','o-\WW'],
        'month'=>['first day of this month','-11 months','+1 month',12,'%Y-%m','Y-m'],
        'year'=>['first day of january','-4 years','+1 year',5,'%Y','Y'],
        default=>['today','-13 days','+1 day',14,'%Y-%m-%d','Y-m-d'],
    };
    [$anchor,$window,$step,$count,$sqlFormat,$labelFormat]=$config;
    $cursor=(new DateTimeImmutable($anchor))->modify($window);
    $from=$cursor->format('Y-m-d');
    $labels=[];
    for($i=0;$i<$count;$i++) {$labels[]=$cursor->format($labelFormat);$cursor=$cursor->modify($step);}
    $read=array_column(all('SELECT DATE_FORMAT(day,?) bucket,SUM(total) n FROM daily_views WHERE day>=? GROUP BY bucket',[$sqlFormat,$from]),'n','bucket');
    $sets=[];
    foreach(['posts'=>'Bài tạo','users'=>'Tài khoản tạo','comments'=>'Bình luận gửi'] as $table=>$label) {
        $raw=array_column(all("SELECT DATE_FORMAT(created_at,?) bucket,COUNT(*) n FROM $table WHERE created_at>=? GROUP BY bucket",[$sqlFormat,$from]),'n','bucket');
        $sets[$label]=array_map(fn($key)=>(int)($raw[$key]??0),$labels);
    }
    $categories=all("SELECT c.name,COUNT(p.id) AS n FROM categories c LEFT JOIN posts p ON p.category_id=c.id AND p.status='published' GROUP BY c.id,c.name ORDER BY c.name");
    $data=['labels'=>$labels,'reads'=>array_map(fn($key)=>(int)($read[$key]??0),$labels),'sets'=>$sets,'categories'=>$categories];
    ?><section class="pro-metrics" data-chart-data="<?= e(json_encode($data,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE)) ?>">
    <div class="section-head"><h2>Thống kê theo thời gian</h2><nav class="tabs" aria-label="Kỳ thống kê">
    <?php foreach(['day'=>'Ngày','week'=>'Tuần','month'=>'Tháng','year'=>'Năm'] as $key=>$label): ?><a <?= ($period?:'day')===$key?'aria-current="page"':'' ?> href="<?= e(url(get('page')?:'admin',['period'=>$key])) ?>"><?= e($label) ?></a><?php endforeach; ?>
    </nav></div><div class="pro-chart-grid">
    <div class="panel"><h3>Lượt đọc</h3><div class="chart-frame"><canvas data-chart="line" role="img" aria-label="Biểu đồ đường lượt đọc"></canvas></div></div>
    <div class="panel"><h3>Bài viết, tài khoản và bình luận</h3><div class="chart-frame"><canvas data-chart="bar" role="img" aria-label="Biểu đồ cột hoạt động"></canvas></div></div>
    <div class="panel"><h3>Bài công khai theo chuyên mục</h3><div class="chart-frame"><canvas data-chart="pie" role="img" aria-label="Biểu đồ tròn bài công khai theo chuyên mục"></canvas></div></div>
    </div><details class="panel"><summary>Bảng số liệu theo kỳ</summary><div class="table-wrap"><table><thead><tr><th>Kỳ</th><th>Lượt đọc</th><?php foreach($sets as $name=>$array): ?><th><?= e($name) ?></th><?php endforeach; ?></tr></thead><tbody>
    <?php foreach($labels as $i=>$label): ?><tr><td><?= e($label) ?></td><td><?= $data['reads'][$i] ?></td><?php foreach($sets as $array): ?><td><?= $array[$i] ?></td><?php endforeach; ?></tr><?php endforeach; ?>
    </tbody></table></div></details></section><?php
}
function pro_calendar(): void {
    $m=get('month');
    $start=preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/D',$m)?new DateTimeImmutable($m.'-01'):new DateTimeImmutable('first day of this month');
    $start=$start->setTime(0,0);
    $end=$start->modify('+1 month');
    $dates=[];
    $window=[$start->format('Y-m-d'),$end->format('Y-m-d')];
    $agenda=all("SELECT id,title,status,publish_at, 'edit' AS route FROM posts
        WHERE status IN ('published','scheduled') AND publish_at>=? AND publish_at<?
        UNION ALL SELECT id,CONCAT('Video: ',title),status,publish_at,'video_edit' FROM videos
        WHERE status IN ('published','scheduled') AND publish_at>=? AND publish_at<?
        ORDER BY publish_at,id,route",[...$window,...$window]);
    foreach($agenda as $event) $dates[substr($event['publish_at'],0,10)][]=$event;
    ?><div class="section-head"><h2><?= e($start->format('m/Y')) ?></h2><nav class="tabs"><a href="<?= e(url('calendar',['month'=>$start->modify('-1 month')->format('Y-m')])) ?>">← Tháng trước</a><a href="<?= e(url('calendar')) ?>">Tháng này</a><a href="<?= e(url('calendar',['month'=>$end->format('Y-m')])) ?>">Tháng sau →</a></nav></div>
<div class="calendar-wrap"><table class="pro-calendar"><thead><tr><?php foreach(['Thứ hai','Thứ ba','Thứ tư','Thứ năm','Thứ sáu','Thứ bảy','Chủ nhật'] as $day): ?><th><?= e($day) ?></th><?php endforeach; ?></tr></thead><tbody>
<?php $cursor=$start->modify('monday this week'); while($cursor<$end): ?><tr><?php for($i=0;$i<7;$i++): $key=$cursor->format('Y-m-d'); ?><td>
<?php if($cursor>=$start&&$cursor<$end): ?><strong><?= (int)$cursor->format('j') ?></strong>
<?php foreach($dates[$key]??[] as $event): ?><a href="<?= e(url($event['route'],['id'=>$event['id']])) ?>"><time><?= e(substr($event['publish_at'],11,5)) ?></time> <?= e($event['title']) ?><small><?= e(STATES[$event['status']]) ?></small></a><?php endforeach; endif; ?>
</td><?php $cursor=$cursor->modify('+1 day'); endfor; ?></tr><?php endwhile; ?></tbody></table></div><?php
}
function pro_versions_page(array $user,array $post): void {
    $args=[$post['id']];
    [$current,$last,$offset,$size]=page_data(count_of('SELECT COUNT(*) FROM pro_versions WHERE post_id=?',$args));
    $versions=all("SELECT v.id,v.snapshot,v.created_at,u.name FROM pro_versions v JOIN users u ON u.id=v.user_id WHERE v.post_id=? ORDER BY v.id DESC LIMIT $size OFFSET $offset",$args);
    ?><div class="actions"><a href="<?= e(url('edit',['id'=>$post['id']])) ?>">← Về bài viết</a></div>
<section class="panel" id="list-results" tabindex="-1"><h2><?= e($post['title']) ?></h2>
<?php if(!$versions): ?><p class="empty">Các phiên bản sẽ xuất hiện sau lần chỉnh nội dung đầu tiên.</p><?php endif; ?>
<?php foreach($versions as $version): $data=json_decode($version['snapshot'],true,512,JSON_THROW_ON_ERROR); ?><details class="version-row"><summary><?= e($data['title']) ?> · <?= e(stamp($version['created_at'])) ?></summary>
<p class="meta">Bản lưu trước thao tác của <?= e($version['name']) ?></p><p><?= e($data['summary']) ?></p><div class="body-text"><?= clean_body($data['body']) ?></div>
<?php if(in_array($post['status'],['draft','pending'],true)): ?><?= quick('restore_version',['id'=>$post['id'],'version'=>$version['id']],'Khôi phục thành bản nháp','secondary','Nội dung hiện tại sẽ được lưu thành một phiên bản. Tiếp tục?') ?>
<?php else: ?><p class="meta">Đưa bài về nháp để có thể khôi phục phiên bản.</p><?php endif; ?></details><?php endforeach; ?>
<?php pagination('versions',$current,$last,['id'=>$post['id']]); ?></section><?php
}
function pro_flags_page(): void {
    $state=get('status')==='closed'?'closed':'open';$args=[$state];
    [$current,$last,$offset,$size]=page_data(count_of('SELECT COUNT(*) FROM pro_flags WHERE state=?',$args));
    $items=all("SELECT f.*,u.name reporter,p.id post_id,p.title,c.body AS comment_body
        FROM pro_flags f JOIN users u ON u.id=f.user_id LEFT JOIN comments c ON f.kind='comment' AND c.id=f.target_id
        LEFT JOIN posts p ON p.id=IF(f.kind='comment',c.post_id,f.target_id)
        WHERE f.state=? ORDER BY f.id DESC LIMIT $size OFFSET $offset",$args); ?>
<nav class="tabs"><a href="<?= e(url('flags')) ?>" <?= $state==='open'?'aria-current="page"':'' ?>>Chờ xử lý</a><a href="<?= e(url('flags',['status'=>'closed'])) ?>" <?= $state==='closed'?'aria-current="page"':'' ?>>Đã xử lý</a></nav>
<div class="panel table-wrap" id="list-results" tabindex="-1"><table><thead><tr><th>Nội dung</th><th>Lý do báo cáo</th><th>Người gửi</th><th>Xử lý</th></tr></thead><tbody>
<?php foreach($items as $flag): ?><tr><td><?= $flag['kind']==='comment'?'Bình luận':'Bài viết' ?><?php if($flag['post_id']): ?><small><a href="<?= e(url('edit',['id'=>$flag['post_id']])) ?>"><?= e($flag['title']) ?></a></small><?php endif; ?>
<?php if($flag['comment_body']): ?><small><?= e($flag['comment_body']) ?></small><?php endif; ?></td><td><?= e($flag['reason']) ?></td><td><?= e($flag['reporter']) ?><small><?= e(stamp($flag['created_at'])) ?></small></td>
<td><?php if($state==='open'): ?><div class="actions"><?= quick('review_flag',['id'=>$flag['id'],'decision'=>'close'],'Đóng báo cáo') ?>
<?php if($flag['kind']==='comment'): ?><?= quick('review_flag',['id'=>$flag['id'],'decision'=>'hide_comment'],'Ẩn bình luận','danger','Ẩn bình luận và đóng báo cáo?') ?><?php endif; ?></div><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table><?php if(!$items): ?><p class="empty">Không có báo cáo trong trạng thái này.</p><?php endif; ?></div>
<?php pagination('flags',$current,$last,['status'=>$state]);
}
function pro_subscribers(): void {
    $q=mb_substr(get('q'),0,100);$args=$q!==''?[like_pattern($q),like_pattern($q)]:[];
    $where=$q!==''?"WHERE u.name LIKE ? ESCAPE '!' OR u.email LIKE ? ESCAPE '!'":'';
    $from='pro_newsletter n JOIN users u ON u.id=n.user_id';
    if (get('export')==='csv') pro_csv(['Tên','Email','Đăng ký'],all("SELECT u.name,u.email,n.subscribed_at FROM $from $where ORDER BY n.subscribed_at DESC,u.id DESC",$args),'machtin-ban-tin.csv');
    [$current,$last,$offset,$size]=page_data(count_of("SELECT COUNT(*) FROM $from $where",$args));
    $items=all("SELECT u.name,u.email,n.subscribed_at FROM $from $where ORDER BY n.subscribed_at DESC,u.id DESC LIMIT $size OFFSET $offset",$args); ?>
<form method="get" class="filters"><input type="hidden" name="page" value="subscribers"><label>Tên hoặc email<input name="q" maxlength="100" value="<?= e($q) ?>"></label><button>Tìm</button><a class="button secondary" href="<?= e(url('subscribers',['q'=>$q,'export'=>'csv'])) ?>">Xuất CSV</a></form>
<div class="panel table-wrap" id="list-results" tabindex="-1"><table><thead><tr><th>Tên</th><th>Email</th><th>Ngày đăng ký</th></tr></thead><tbody>
<?php foreach($items as $item): ?><tr><td><?= e($item['name']) ?></td><td><?= e($item['email']) ?></td><td><?= e(stamp($item['subscribed_at'])) ?></td></tr><?php endforeach; ?></tbody></table>
<?php if(!$items): ?><p class="empty">Không có đăng ký phù hợp.</p><?php endif; ?></div><?php pagination('subscribers',$current,$last,['q'=>$q]);
}
function pro_autosave_panel(int $post,int $user): void {
    $last=row('SELECT snapshot,saved_at FROM pro_autosaves WHERE user_id=? AND post_key=?',[$user,$post]);
    ?><p class="meta" data-autosave-status role="status">Tự lưu riêng khi bạn chỉnh sửa.</p>
    <?php if($last): ?><button type="button" class="secondary" data-resume-draft="<?= e($last['snapshot']) ?>">Nạp bản tự lưu · <?= e(stamp($last['saved_at'])) ?></button><?php endif; ?><?php
}
