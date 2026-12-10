<?php
// Instalador temporario Salud (Agencia Nzila). Apaga a si mesmo no fim.
if (($_GET['t'] ?? '') !== 'nz7q4salud') { http_response_code(404); exit; }
@set_time_limit(900); @ini_set('memory_limit', '512M');
header('Content-Type: text/plain; charset=utf-8');
$pub  = __DIR__;
$base = dirname($pub);
$zip  = $base . '/deploy-salud.zip';
$tmp  = $base . '/deploy-tmp';
$old  = $base . '/lp-raiz-antiga-2026-12-10';
$url  = 'https://codeload.github.com/designsilvestre/Salud-v2/zip/refs/heads/deploy-hostinger';
$fp = fopen($zip, 'w'); $ch = curl_init($url);
curl_setopt_array($ch, [CURLOPT_FILE => $fp, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 800, CURLOPT_USERAGENT => 'salud-installer']);
$ok = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch); fclose($fp);
clearstatcache(); echo "1. download: HTTP $code, " . round(filesize($zip)/1048576,1) . " MB $err\n";
if (!$ok || $code != 200 || filesize($zip) < 100000000) { echo "ERRO no download, nada foi alterado.\n"; exit; }
$z = new ZipArchive; if ($z->open($zip) !== true) { echo "ERRO ao abrir zip, nada foi alterado.\n"; exit; }
$z->extractTo($tmp); $z->close();
$src = glob($tmp . '/*', GLOB_ONLYDIR)[0] ?? '';
if (!is_file($src . '/index.php') || !is_dir($src . '/couch')) { echo "ERRO: pacote incompleto, nada foi alterado.\n"; exit; }
echo "2. extraido em $src\n";
@mkdir($old, 0755, true);
foreach (['index.html','css','js','images','video','.htaccess'] as $f) {
  if (file_exists("$pub/$f")) { echo (rename("$pub/$f", "$old/$f") ? "   movido para lp-raiz-antiga: $f\n" : "   FALHA ao mover $f\n"); }
}
foreach (array_merge(glob("$src/*"), glob("$src/.htaccess")) as $p) {
  $n = basename($p);
  if (file_exists("$pub/$n")) { echo "   ja existe, mantido: $n\n"; continue; }
  echo (rename($p, "$pub/$n") ? "   instalado: $n\n" : "   FALHA: $n\n");
}
echo "3. concluido\n";
@unlink($zip);
unlink(__FILE__);
echo "4. instalador removido\n";
