<?php
function search_tokens(string $query,int $limit=8): array {
    preg_match_all('/[\p{L}\p{N}]+/u',mb_strtolower(normalize_text($query)),$matches);
    return array_slice(array_values(array_unique($matches[0])),0,$limit);
}
function search_fold_sql(string $expression): string {
    // Collation bỏ khác biệt dấu và chữ hoa; quy đổi thêm đ thành d.
    return "REPLACE(LOWER($expression),'đ','d') COLLATE utf8mb4_unicode_ci";
}
function search_post_match(array $tokens): array {
    $fields=['p.title'=>12,'p.summary'=>7,'c.name'=>6,"REGEXP_REPLACE(p.body,'<[^>]+>',' ')"=>2];
    $where=[];$score=[];$params=[];
    foreach($tokens as $token) {
        $matches=[];
        foreach($fields as $field=>$weight) {
            $test=search_fold_sql($field)." LIKE ? ESCAPE '!'";
            $matches[]=$test;
            $score[]="CASE WHEN $test THEN $weight ELSE 0 END";
        }
        $tag="EXISTS(SELECT 1 FROM post_tags pt JOIN tags t ON t.id=pt.tag_id WHERE pt.post_id=p.id AND ".search_fold_sql('t.name')." LIKE ? ESCAPE '!')";
        $matches[]=$tag;$score[]="CASE WHEN $tag THEN 8 ELSE 0 END";
        $where[]='('.implode(' OR ',$matches).')';
        array_push($params,...array_fill(0,count($matches),like_pattern(str_replace('đ','d',$token))));
    }
    return [implode(' AND ',$where)?:'0=1',implode(' + ',$score)?:'0',$params];
}
function searched_posts(string $where,array $args,string $query,string $sort,int $size,int $offset): array {
    [$match,$score,$terms]=search_post_match(search_tokens($query));
    $order=match($sort){'newest'=>'p.publish_at DESC','popular'=>'p.views DESC,p.publish_at DESC',default=>"($score) DESC,p.publish_at DESC"};
    return public_posts("($where) AND ($match)",[...$args,...$terms],$order,"$size OFFSET $offset",
        in_array($sort,['newest','popular'],true)?[]:$terms,searchPreview:true);
}
function search_token_pattern(array $tokens): ?string {
    $groups=['a'=>'aàáảãạăằắẳẵặâầấẩẫậ','e'=>'eèéẻẽẹêềếểễệ','i'=>'iìíỉĩị',
        'o'=>'oòóỏõọôồốổỗộơờớởỡợ','u'=>'uùúủũụưừứửữự','y'=>'yỳýỷỹỵ','d'=>'dđ'];
    $map=[];
    foreach($groups as $letters) foreach(preg_split('//u',$letters,-1,PREG_SPLIT_NO_EMPTY) as $char) $map[$char]="[$letters]";
    $patterns=[];
    foreach($tokens as $token) {
        $pattern='';
        foreach(preg_split('//u',$token,-1,PREG_SPLIT_NO_EMPTY) as $char) $pattern.=$map[$char]??preg_quote($char,'~');
        $patterns[]=$pattern;
    }
    return $patterns?'~('.implode('|',$patterns).')~iu':null;
}
function search_highlight(string $value,array $tokens): string {
    $pattern=search_token_pattern($tokens);
    if (!$pattern) return e($value);
    $parts=preg_split($pattern,normalize_text($value),-1,PREG_SPLIT_DELIM_CAPTURE);
    $html='';
    foreach($parts as $index=>$part) $html.=$index%2?'<mark>'.e($part).'</mark>':e($part);
    return $html;
}
function search_excerpt(array $item,array $tokens): string {
    $summary=$item['summary'];
    $pattern=search_token_pattern($tokens);
    if (!$pattern||preg_match($pattern,$summary)||!isset($item['search_body'])) return $summary;
    $content=normalize_text(html_entity_decode(strip_tags(str_replace('><','> <',$item['search_body'])),ENT_QUOTES,'UTF-8'));
    $content=trim(preg_replace('/\s+/u',' ',$content)??$content);
    if (!preg_match($pattern,$content,$match,PREG_OFFSET_CAPTURE)) return $summary;
    $offset=max(0,mb_strlen(substr($content,0,$match[0][1]))-55);
    return ($offset?'… ':'').mb_substr($content,$offset,165).(mb_strlen($content)>$offset+165?' …':'');
}
function related_posts(array $post): array {
    $ignore=['của','cho','các','những','trong','một','khi','nào','thế','như','với','được','dùng','cách','bài'];
    $tokens=array_slice(array_values(array_filter(search_tokens($post['title'].' '.$post['summary'],60),
        fn(string $word)=>mb_strlen($word)>=3&&!in_array($word,$ignore,true))),0,10);
    $order="CASE WHEN p.category_id=? THEN 32 WHEN c.parent_id=?
        OR (c.parent_id IS NOT NULL AND c.parent_id=(SELECT parent_id FROM categories WHERE id=?)) THEN 12 ELSE 0 END
        + 9*(SELECT COUNT(*) FROM post_tags pt JOIN post_tags source ON source.tag_id=pt.tag_id WHERE pt.post_id=p.id AND source.post_id=?)";
    $id=(int)$post['id'];$category=(int)$post['category_id'];$args=[$category,$category,$category,$id];
    foreach($tokens as $token) {
        $order.=" + CASE WHEN ".search_fold_sql('p.title')." LIKE ? ESCAPE '!' THEN 3 WHEN ".search_fold_sql('p.summary')." LIKE ? ESCAPE '!' THEN 1 ELSE 0 END";
        $pattern=like_pattern(str_replace('đ','d',$token));array_push($args,$pattern,$pattern);
    }
    return public_posts('p.id<>?',[$id],"($order) DESC,p.publish_at DESC",'6',$args);
}
