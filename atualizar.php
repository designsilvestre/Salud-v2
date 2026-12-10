<?php
// Atualizador temporario Salud: depoimentos editaveis. Faz backup, troca 3 arquivos, instala o seed e se apaga.
if (($_GET['t'] ?? '') !== 'nz7q4upd') { http_response_code(404); exit; }
header('Content-Type: text/plain; charset=utf-8');
$pub = __DIR__; $bk = dirname($pub) . '/_backup-2026-12-10-depoimentos';
$sha = 'f16eb2870987507e81c3fe08e594e2c514c683ed';
function get($u) { $c = curl_init($u); curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => 1, CURLOPT_FOLLOWLOCATION => 1, CURLOPT_TIMEOUT => 60]); $d = curl_exec($c); $h = curl_getinfo($c, CURLINFO_HTTP_CODE); curl_close($c); return $h == 200 ? $d : false; }
$files = ['index.php', 'js/main.js', 'couch/includes/kcfinder/config.php'];
$new = [];
foreach ($files as $f) { $d = get("https://raw.githubusercontent.com/designsilvestre/Salud-v2/$sha/$f"); if (!$d || strlen($d) < 1000) { echo "ERRO ao baixar $f, nada foi alterado.\n"; exit; } $new[$f] = $d; }
$seed = get('https://raw.githubusercontent.com/designsilvestre/Salud-v2/deploy-tools/seed-dep.php');
if (!$seed) { echo "ERRO ao baixar seed, nada foi alterado.\n"; exit; }
foreach ($files as $f) { @mkdir(dirname("$bk/$f"), 0755, true); if (!copy("$pub/$f", "$bk/$f")) { echo "ERRO no backup de $f, nada foi alterado.\n"; exit; } echo "backup: $f\n"; }
foreach ($new as $f => $d) { echo "atualizado: $f (" . file_put_contents("$pub/$f", $d) . " bytes)\n"; }
file_put_contents("$pub/seed-dep.php", $seed); echo "seed instalado\n";
unlink(__FILE__); echo "atualizador removido\n";
