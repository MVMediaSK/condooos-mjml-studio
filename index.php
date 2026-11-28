<?php
// condooOS MJML Studio – Einstieg. Die Seite darf nur als iframe in condooOS (app.condoo.io) laden.
// Der Browser setzt frame-ancestors zuverlässig durch; zusätzlich lehnen wir direkte Aufrufe ab (Sec-Fetch-Dest).
ini_set('display_errors', '0');
require __DIR__ . '/inc/lib.php';

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Content-Type-Options: nosniff');
$einbetter = ist_lokal() ? "'self' " . implode(' ', ERLAUBTE_EINBETTER) : implode(' ', ERLAUBTE_EINBETTER);
header("Content-Security-Policy: frame-ancestors $einbetter; default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; connect-src 'self'; font-src 'self'; base-uri 'self'; form-action 'none'; object-src 'none'");

$ziel = $_SERVER['HTTP_SEC_FETCH_DEST'] ?? '';
if (isset($_GET['gesperrt']) || (!ist_lokal() && $ziel !== '' && $ziel !== 'iframe')) {
  http_response_code(403);
  readfile(__DIR__ . '/inc/gesperrt.html');
  exit;
}

sitzung_ausstellen();
readfile(__DIR__ . '/inc/app.html');
