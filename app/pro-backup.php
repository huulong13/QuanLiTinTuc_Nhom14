<?php
function pro_backup_dir(): string {
    $config=require dirname(__DIR__).'/config.pro.php';
    $place=realpath($config['backup_dir']);
    $root=realpath($_SERVER['DOCUMENT_ROOT']??dirname(__DIR__,2));
    $project=realpath(dirname(__DIR__));
    if (!$place || !$root || !$project || !is_dir($place)) fail('Thư mục sao lưu chưa sẵn sàng.');
    $path=fn(string $value): string=>rtrim(strtolower(str_replace('\\','/',$value)),'/').'/';
    if (str_starts_with($path($place),$path($root))||str_starts_with($path($place),$path($project))) fail('Thư mục sao lưu phải nằm ngoài web root.');
    return $place;
}
function pro_export_backup(int $actor): string {
    $lock=(int)count_of("SELECT GET_LOCK(CONCAT(DATABASE(),'.machtin.backup'),0)");
    if ($lock!==1) fail('Đang có bản sao lưu khác chạy.');
    $stream=null; $part=null; $file=null; $complete=false;
    try {
        $dir=pro_backup_dir();
        $name='mach-tin-'.date('Ymd-His').'-'.bin2hex(random_bytes(5)).'.sql';
        $file=$dir.DIRECTORY_SEPARATOR.$name;
        $part=$file.'.partial';
        $stream=@fopen($part,'xb');
        if (!$stream) fail('Không thể mở tệp sao lưu.');
        $write=function(string $statement) use($stream): void {
            if (fwrite($stream,$statement)!==strlen($statement)) throw new RuntimeException('Incomplete backup write');
        };
        db()->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        db()->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY');
        $write("-- Mach Tin 2.0 backup\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n");
        $tables=run("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_TYPE='BASE TABLE' ORDER BY TABLE_NAME")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            if (!preg_match('/^[a-z][a-z0-9_]*$/D',$table)) throw new RuntimeException('Unexpected table identifier');
            $definition=run("SHOW CREATE TABLE $table")->fetch(PDO::FETCH_NUM);
            $write("\n".$definition[1].";\n");
            // Chỉ dùng tên bảng từ schema tự quản lý. Giá trị được biểu diễn
            // bằng literal hex để phục hồi nguyên UTF-8 mà không phụ thuộc SQL mode.
            $rows=run("SELECT * FROM $table");
            while ($record=$rows->fetch(PDO::FETCH_NUM)) {
                $values=array_map(fn($value)=>$value===null?'NULL':($value===''?"''":"CONVERT(UNHEX('".bin2hex((string)$value)."') USING utf8mb4)"),$record);
                $write("INSERT INTO $table VALUES(".implode(',',$values).");\n");
            }
        }
        $write("SET FOREIGN_KEY_CHECKS=1;\n-- Dump completed\n");
        db()->commit();
        fclose($stream); $stream=null;
        if (!rename($part,$file) || file_put_contents($file.'.sha256',hash_file('sha256',$file),LOCK_EX)!==64) fail('Không hoàn tất được bản sao.');
        $complete=true;
        audit($actor,'Sao lưu database từ CMS');
        return $name;
    } catch(Throwable $error) {
        if (db()->inTransaction()) db()->rollBack();
        throw $error;
    } finally {
        if ($stream) fclose($stream);
        if ($part && is_file($part)) @unlink($part);
        if (!$complete && $file && is_file($file)) @unlink($file);
        run("SELECT RELEASE_LOCK(CONCAT(DATABASE(),'.machtin.backup'))");
    }
}
