<?php
function config_fields(): array {
    return [
        'brand'=>['Tên website',2,45],
        'description'=>['Giới thiệu website',2,150],
        'announcement'=>['Thông báo cho độc giả',0,220],
        'footer_contact'=>['Thông tin liên hệ ở chân trang',0,450],
        'contact_email'=>['Email liên hệ',0,190],
        'facebook'=>['Facebook',0,600], 'youtube'=>['YouTube',0,600], 'instagram'=>['Instagram',0,600],
        'tiktok'=>['TikTok',0,600], 'zalo'=>['Zalo',0,600],
    ];
}
function store_site_settings(int $actor): void {
    $values=[];
    foreach (config_fields() as $key=>[$label,$min,$max]) {
        $value=bounded($key,$min,$max,$label);
        if ($value!=='' && $key==='contact_email' && !filter_var($value,FILTER_VALIDATE_EMAIL)) fail('Email liên hệ chưa hợp lệ.');
        if ($value!=='' && in_array($key,['facebook','youtube','instagram','tiktok','zalo'],true)
            && (!filter_var($value,FILTER_VALIDATE_URL) || parse_url($value,PHP_URL_SCHEME)!=='https')) fail("$label cần là liên kết HTTPS hợp lệ.");
        $values[$key]=$value;
    }
    $logo=(int)post('logo_id');
    if ($logo && !row('SELECT id FROM media WHERE id=?',[$logo])) fail('Ảnh logo chưa hợp lệ.');
    $values['logo_id']=(string)$logo;
    foreach (['show_latest','show_featured','show_categories','show_banner'] as $key) $values[$key]=post($key)==='1'?'1':'0';
    foreach ($values as $key=>$value) run('INSERT INTO settings VALUES(?,?) ON DUPLICATE KEY UPDATE value=?',[$key,$value,$value]);
    audit($actor,'Cập nhật nhận diện, trang chủ và thông tin liên hệ');
}
function enabled_section(string $key): bool {
    return (settings()[$key]??'1')==='1';
}
