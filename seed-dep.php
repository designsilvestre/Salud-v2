<?php
// Preenche os depoimentos atuais no painel (Salud). Apaga a si mesmo no fim.
if (($_GET['t'] ?? '') !== 'nz7q4dep') { http_response_code(404); exit; }
header('Content-Type: text/plain; charset=utf-8');
define('K_COUCH_DIR', __DIR__ . '/couch/');
require K_COUCH_DIR . 'config.php';
$pdo = new PDO('mysql:host=' . K_DB_HOST . ';dbname=' . K_DB_NAME . ';charset=utf8mb4', K_DB_USER, K_DB_PASSWORD);
$pfx = defined('K_DB_TABLES_PREFIX') ? K_DB_TABLES_PREFIX : '';
$base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
function ser($var, $inner = false) { if ($inner) { foreach ($var as $k => $v) { $var[$k] = is_array($v) ? ser($v, true) : base64_encode($v); } return $var; } return serialize(ser($var, true)); }
$tpl = $pdo->query("select id from {$pfx}couch_templates where name='index.php'")->fetchColumn();
$page = $pdo->query("select id from {$pfx}couch_pages where template_id=" . (int)$tpl . " order by id limit 1")->fetchColumn();
$fid = $pdo->prepare("select id from {$pfx}couch_fields where template_id=? and name=?");
$fid->execute([$tpl, 'depoimentos']); $f = $fid->fetchColumn();
if (!$tpl || !$page || !$f) { echo "ERRO: campo depoimentos ainda não registrado (abra o site logado como admin e tente de novo). tpl=$tpl page=$page field=$f\n"; exit; }
$L = [['José Paulo','Prótese protocolo','depo-jose-paulo','faces/01-jose-paulo-lg'],['Araci','Facetas','depo-araci','portal/p-araci'],['Eliana','Facetas','depo-eliana','portal/p-eliana'],['Marlene','Facetas','depo-marlene','portal/p-marlene'],['Luana','Atendimento infantil','depo-luana','portal/p-luana'],['Simone','Prótese','depo-simone','portal/p-simone'],['Livia Ruiz','Canal e especialidades','depo-canal','portal/p-canal']];
$rows = [];
foreach ($L as $r) $rows[] = ['dep_nome' => $r[0], 'dep_trat' => $r[1], 'dep_capa' => $base . "assets/img/{$r[3]}.jpg", 'dep_video' => $base . "assets/video/depoimentos/{$r[2]}.mp4"];
$st = $pdo->prepare("insert into {$pfx}couch_data_text (page_id, field_id, value, search_value) values (?,?,?,'') on duplicate key update value=values(value)");
$st->execute([$page, $f, ser($rows)]);
$fid->execute([$tpl, 'video_sedacao']); $fs = $fid->fetchColumn();
if ($fs) { $st->execute([$page, $fs, $base . 'assets/video/depoimentos/sedacao.mp4']); echo "ok: video da sedacao gravado\n"; }
echo "ok: " . count($rows) . " depoimentos gravados (page $page, field $f)\n";
unlink(__FILE__);
echo "seed removido\n";
