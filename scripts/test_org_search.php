<?php
$base='http://127.0.0.1:8000';
function getc($u){ global $base; $c = @file_get_contents($base.$u); if($c===false){ echo "REQUEST_FAIL:$u\n"; exit(1);} return $c; }
$c = getc('/organizations');
if (strpos($c,'Nao existem organizacoes cadastradas') !== false) {
    echo "NO_ORGS\n";
    passthru('php artisan db:seed --class=OrganizationSeeder', $ret);
    if($ret!==0){ echo "SEED_FAIL\n"; exit(1);}
    sleep(1);
    $c = getc('/organizations');
}
if (preg_match('/<tbody>\s*<tr>\s*<td>([^<]+)</s', $c, $m)) {
    $name = trim($m[1]);
    echo "FOUND_NAME: $name\n";
    $sub = substr($name,0,min(4,strlen($name)));
    $r = getc('/organizations?name='.urlencode($sub));
    if (strpos($r,$name)!==false) echo "SEARCH_BY_NAME_OK\n"; else echo "SEARCH_BY_NAME_FAIL\n";
} else {
    echo "NO_NAME_FOUND_IN_TABLE\n";
}
if (preg_match('/<tbody>\s*<tr>\s*<td>[^<]+<\/td>\s*<td>([^<]+)</s', $c, $m2)) {
    $slug = trim($m2[1]);
    echo "FOUND_SLUG: $slug\n";
    $subl = substr($slug,0,min(4,strlen($slug)));
    $r2 = getc('/organizations?slug='.urlencode($subl));
    if (strpos($r2,$slug)!==false) echo "SEARCH_BY_SLUG_OK\n"; else echo "SEARCH_BY_SLUG_FAIL\n";
} else {
    echo "NO_SLUG_FOUND_IN_TABLE\n";
}
