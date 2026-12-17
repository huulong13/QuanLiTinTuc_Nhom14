<?php
// Dùng cùng các đoạn văn bản cho giọng trình duyệt và giọng cục bộ.
function article_speech_parts(array $item): array {
    $body = preg_replace('~</(?:p|li|h[23]|tr|blockquote)>|<br\s*/?>~i', "\n", clean_body($item['body']));
    $body = html_entity_decode(strip_tags($body), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $parts = [];
    foreach (preg_split('/\R/u', $item['title'].".\n".$body) as $paragraph) {
        $paragraph = trim(preg_replace('/\s+/u', ' ', $paragraph));
        if ($paragraph === '') continue;
        foreach (preg_split('/(?<=[.!?…]) +/u', $paragraph) as $sentence) {
            if (mb_strlen($sentence) <= 180) {
                $parts[] = $sentence;
                continue;
            }
            preg_match_all('/.{1,180}(?: +|$)|.{1,180}/u', $sentence, $chunks);
            foreach ($chunks[0] as $chunk) $parts[] = trim($chunk);
        }
    }
    return $parts;
}

function article_speech_controls(array $item): void { ?>
    <section class="article-speech" data-article-speech
        data-parts="<?= e(json_encode(article_speech_parts($item), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>"
        data-audio-url="speech-audio.php?id=<?= (int)$item['id'] ?>" aria-label="Trình đọc bài viết" hidden>
        <div class="article-speech-controls">
            <button type="button" class="listen-trigger" data-speech-play>
                <span class="listen-symbol"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 5.8a.8.8 0 0 0-1.2.7v11a.8.8 0 0 0 1.2.7l8.7-5.5a.8.8 0 0 0 0-1.4z"/></svg></span>
                <span>Nghe bài viết</span>
            </button>
            <button type="button" data-speech-pause hidden>Tạm dừng</button>
            <button type="button" data-speech-resume hidden>Tiếp tục</button>
            <button type="button" data-speech-stop hidden>Dừng</button>
            <label class="article-speech-rate"><select data-speech-rate aria-label="Tốc độ đọc">
                <option value=".75">0.75×</option><option value="1" selected>1×</option><option value="1.25">1.25×</option><option value="1.5">1.5×</option>
            </select></label>
        </div>
        <audio data-speech-audio preload="none" hidden></audio>
    </section>
<?php }

