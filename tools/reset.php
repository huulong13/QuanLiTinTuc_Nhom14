<?php
if(PHP_SAPI!=='cli') exit;
require dirname(__DIR__).'/app/core.php';
$email=$argv[1]??'';
if (!filter_var($email,FILTER_VALIDATE_EMAIL) || !($code=issue_reset($email))) {
    fwrite(STDERR,"Cung cấp email của một tài khoản đang hoạt động.\n"); exit(1);
}
echo rtrim($config['base_url'],'/').'/'.url('reset',['token'=>$code]).PHP_EOL;
