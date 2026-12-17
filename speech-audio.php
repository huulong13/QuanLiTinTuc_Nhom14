<?php
declare(strict_types=1);
require __DIR__.'/app/core.php';
require __DIR__.'/app/article-speech.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
$part = filter_input(INPUT_GET, 'part', FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
if (!is_int($id) || !is_int($part)) {
    http_response_code(400);
    exit;
}
$item = row("SELECT title,body FROM posts WHERE id=? AND status='published'", [$id]);
$text = $item ? (article_speech_parts($item)[$part] ?? null) : null;
if ($text === null) {
    http_response_code(404);
    exit;
}

$engine = __DIR__.'/tools/speech-engine';
$cache = __DIR__.'/tools/speech-cache';
$key = hash('sha256', "vais1000-medium-piper-1.9\n".$text);
$wav = $cache.'/'.$key.'.wav';

if (!is_file($wav)) {
    // Cache nội bộ và chỉ chạy một tiến trình tổng hợp giọng nói mỗi lần.
    if (!is_file($engine.'/python/python.exe') || !function_exists('proc_open')
        || (!is_dir($cache) && !@mkdir($cache, 0775, true) && !is_dir($cache))) {
        http_response_code(503);
        exit;
    }
    $lock = @fopen($cache.'/piper.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX)) {
        http_response_code(503);
        exit;
    }
    try {
        if (!is_file($wav)) {
            $work = $cache.'/'.$key.'.tmp.wav';
            $command = [$engine.'/python/python.exe', '-B', $engine.'/speak.py', $work];
            $process = @proc_open($command, [['pipe','r'], ['file','NUL','w'], ['file','NUL','w']], $pipes,
                $engine, null, ['bypass_shell'=>true]);
            if (!is_resource($process)) throw new RuntimeException('Không khởi động được Piper.');
            fwrite($pipes[0], $text);
            fclose($pipes[0]);
            $deadline = microtime(true) + 15;
            while (($state = proc_get_status($process))['running'] && microtime(true) < $deadline) {
                usleep(30000);
            }
            if ($state['running']) proc_terminate($process);
            proc_close($process);
            if ($state['running'] || $state['exitcode'] !== 0 || !is_file($work)
                || file_get_contents($work, false, null, 0, 4) !== 'RIFF' || !rename($work, $wav)) {
                if (is_file($work)) unlink($work);
                throw new RuntimeException('Không tạo được âm thanh Piper.');
            }
        }
    } catch (RuntimeException $error) {
        error_log($error->getMessage());
        http_response_code(503);
        exit;
    } finally {
        fclose($lock);
    }
}
header('Content-Type: audio/wav');
header('Content-Length: '.filesize($wav));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
readfile($wav);
