<?php
declare(strict_types=1);
require __DIR__.'/app/core.php';
require __DIR__.'/app/video-files.php';
if (!in_array($_SERVER['REQUEST_METHOD'],['GET','HEAD'],true)) {header('Allow: GET, HEAD');http_response_code(405);exit;}
ini_set('session.use_strict_mode','1');
session_name('MACHTIN_SESSION');
session_start(['read_and_close'=>true]);
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$video=$id?video_row($id):null;
if (!$video||$video['source']!=='upload'||($video['status']!=='published'&&!video_can_edit(signed_in(),$video))) {
    http_response_code(404); exit;
}
$path=video_file_path($video['asset']);
if (!is_file($path)||!($file=fopen($path,'rb'))) {http_response_code(404);exit;}
$size=filesize($path);$from=0;$to=$size-1;
$range=$_SERVER['HTTP_RANGE']??'';
if ($range!=='') {
    if (!preg_match('/^bytes=(\d{0,12})-(\d{0,12})$/D',$range,$m)||($m[1]===''&&($m[2]===''||(int)$m[2]===0))) {
        header("Content-Range: bytes */$size");http_response_code(416);exit;
    }
    if ($m[1]==='') $from=max(0,$size-(int)$m[2]);
    else {$from=(int)$m[1];if($m[2]!=='')$to=min($to,(int)$m[2]);}
    if ($from>=$size||$to<$from) {header("Content-Range: bytes */$size");http_response_code(416);exit;}
    http_response_code(206);header("Content-Range: bytes $from-$to/$size");
}
header('Content-Type: '.(str_ends_with($path,'.webm')?'video/webm':'video/mp4'));
header('X-Content-Type-Options: nosniff');
header('Accept-Ranges: bytes');
header('Cache-Control: private, no-store');
header('Content-Length: '.($to-$from+1));
if ($_SERVER['REQUEST_METHOD']==='HEAD') exit;
fseek($file,$from);
for($remaining=$to-$from+1;$remaining>0&&!connection_aborted();) {
    $chunk=fread($file,min(65536,$remaining));
    if($chunk===false||$chunk==='') break;
    echo $chunk;$remaining-=strlen($chunk);
    flush();
}
fclose($file);
