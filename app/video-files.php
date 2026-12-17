<?php
const VIDEO_MAX_BYTES=48*1024*1024;
function video_youtube_id(string $url): string {
    $parts=parse_url($url);
    if (!$parts || strtolower($parts['scheme']??'')!=='https' || (isset($parts['user']) || isset($parts['pass'])) || isset($parts['port'])) fail('Nhập liên kết HTTPS từ YouTube.');
    $host=strtolower($parts['host']??''); $path=trim($parts['path']??'','/');
    $id='';
    if ($host==='youtu.be') $id=$path;
    elseif (in_array($host,['youtube.com','www.youtube.com','m.youtube.com','www.youtube-nocookie.com','youtube-nocookie.com'],true)) {
        if ($path==='watch') {parse_str($parts['query']??'',$query);$id=is_string($query['v']??null)?$query['v']:'';}
        elseif (preg_match('~^(?:embed|shorts|live)/([^/]+)$~D',$path,$match)) $id=$match[1];
    }
    if (!preg_match('/^[A-Za-z0-9_-]{11}$/D',$id)) fail('Không xác định được mã video YouTube trong liên kết.');
    return $id;
}
function video_mp4_boxes($handle,int $start,int $end): array {
    $boxes=[];
    for ($pos=$start;$pos+8<=$end;) {
        if (count($boxes)>4096 || fseek($handle,$pos)!==0) return [];
        $header=fread($handle,8);
        if (strlen($header)!==8) return [];
        $meta=unpack('Nlength/a4name',$header);$size=$meta['length'];$head=8;
        if ($size===1) {
            $wide=fread($handle,8); if(strlen($wide)!==8) return [];
            $n=unpack('Nhigh/Nlow',$wide); if ($n['high']!==0) return [];
            $size=$n['low'];$head=16;
        } elseif (!$size) $size=$end-$pos;
        if ($size<$head || $size>$end-$pos) return [];
        $boxes[]=[$meta['name'],$pos+$head,$pos+$size];
        $pos+=$size;
    }
    return $boxes;
}
function validate_mp4(string $path,int $size): ?int {
    $handle=fopen($path,'rb');
    if (!$handle) fail('Không đọc được video.');
    try {
        $root=video_mp4_boxes($handle,0,$size);
        $types=array_column($root,0);
        if (!in_array('ftyp',$types,true) || !in_array('mdat',$types,true) || !in_array('moov',$types,true)) fail('Tệp MP4 thiếu dữ liệu hình ảnh hoặc metadata.');
        $duration=null;$picture=false;
        foreach($root as [$name,$a,$b]) if ($name==='moov') {
            foreach(video_mp4_boxes($handle,$a,$b) as [$type,$left,$right]) {
                if ($type==='mvhd') {
                    fseek($handle,$left);$d=fread($handle,min(40,$right-$left));
                    if(strlen($d)>=20 && ord($d[0])===0) {
                        $n=unpack('Nscale/Nticks',substr($d,12,8));
                        if($n['scale']>0&&$n['ticks']>0) $duration=max(1,(int)ceil($n['ticks']/$n['scale']));
                    }
                }
                if ($type==='trak') foreach(video_mp4_boxes($handle,$left,$right) as [$track,$x,$y]) if($track==='mdia') {
                    foreach(video_mp4_boxes($handle,$x,$y) as [$media,$from,$to]) if($media==='hdlr'&&$to-$from>=12) {
                        fseek($handle,$from+8); if(fread($handle,4)==='vide') $picture=true;
                    }
                }
            }
        }
        if (!$picture) fail('Tệp MP4 không chứa luồng hình ảnh.');
        return $duration;
    } finally { fclose($handle); }
}
function validate_webm(string $path): void {
    $header=file_get_contents($path,false,null,0,1048576);
    if (!$header || !str_starts_with($header,"\x1a\x45\xdf\xa3") ||
        strpos(substr($header,0,256),"\x42\x82\x84webm")===false ||
        strpos($header,"\x18\x53\x80\x67")===false) fail('Tệp WebM không có cấu trúc hợp lệ.');
    $tracks=strpos($header,"\x16\x54\xae\x6b");
    $cluster=strpos($header,"\x1f\x43\xb6\x75");
    if ($tracks===false||$cluster===false||$tracks>=$cluster||strpos(substr($header,$tracks,$cluster-$tracks),"\x83\x81\x01")===false) fail('Tệp WebM thiếu luồng hình ảnh.');
}
function video_uploaded_asset(): array {
    $file=$_FILES['video_file']??[];
    if (($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK||
        !is_uploaded_file($file['tmp_name']) || $file['size']<=0 || $file['size']>VIDEO_MAX_BYTES) {
        fail('Tải tệp MP4 hoặc WebM hợp lệ, tối đa 48 MB và trong giới hạn PHP.');
    }
    $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $formats=['mp4'=>'video/mp4','webm'=>'video/webm'];
    if (($formats[$ext]??null)!==$mime) fail('Định dạng tệp phải khớp MP4 hoặc WebM.');
    $duration=null;
    if ($ext==='mp4') $duration=validate_mp4($file['tmp_name'],$file['size']);
    else validate_webm($file['tmp_name']);
    $name=bin2hex(random_bytes(16)).'.'.$ext;
    if (!move_uploaded_file($file['tmp_name'],video_file_path($name))) fail('Không lưu được tệp video.');
    return [$name,$duration];
}
function video_file_path(string $name): string {
    if (!preg_match('/^[a-f0-9]{32}\.(mp4|webm)$/D',$name)) fail('Tên tệp video không hợp lệ.');
    return dirname(__DIR__).'/storage/videos/'.$name;
}
function video_uploaded_poster(): ?string {
    $file=$_FILES['video_poster']??[];
    if (($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
    if ($file['error']!==UPLOAD_ERR_OK || $file['size']>6*1024*1024 || !is_uploaded_file($file['tmp_name'])) fail('Thumbnail phải là ảnh tối đa 6 MB.');
    $dims=@getimagesize($file['tmp_name']);$mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!$dims||$dims['mime']!==$mime||$dims[0]*$dims[1]>18000000) fail('Ảnh thumbnail không hợp lệ hoặc quá lớn.');
    $image=match($mime){'image/jpeg'=>@imagecreatefromjpeg($file['tmp_name']),'image/png'=>@imagecreatefrompng($file['tmp_name']),'image/webp'=>@imagecreatefromwebp($file['tmp_name']),default=>false};
    if(!$image) fail('Chỉ hỗ trợ thumbnail JPEG, PNG hoặc WebP.');
    $path='assets/uploads/'.bin2hex(random_bytes(16)).'.webp';
    $scaled=imagescale($image,min(1000,$dims[0]));
    if(!$scaled||!imagewebp($scaled,dirname(__DIR__).'/'.$path,84)) fail('Không ghi được ảnh thumbnail.');
    return $path;
}
