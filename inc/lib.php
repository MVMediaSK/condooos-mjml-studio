<?php
// condooOS MJML Studio – gemeinsame Helfer (API-Schlüssel, Sitzung, Limits).
// Geheimes liegt NIE im Repo, sondern auf dem Server im privaten Ordner (<vhost>/private/):
//   tools-mjml-api-key.txt   eigener API-Schlüssel (sk-ant-…); fehlt er, wird anthropic-api-key.txt genutzt
// Zähler für die Tageslimits: tools-mjml-zaehler.json (legt das Skript selbst an).

const ERLAUBTE_EINBETTER = ['https://app.condoo.io'];   // nur hier darf das Tool als iframe laden
const SITZUNG_COOKIE     = 'mjs';
const SITZUNG_DAUER      = 12 * 3600;                   // Sekunden

function ist_lokal(): bool {
  return in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);
}

function privat_ordner(): string {
  $kandidaten = [dirname($_SERVER['DOCUMENT_ROOT'] ?? __DIR__) . '/private', dirname(__DIR__, 3) . '/private', dirname(__DIR__) . '/.privat'];
  foreach ($kandidaten as $o) if (is_dir($o)) return $o;
  return '';
}

function api_schluessel(): string {
  $o = privat_ordner();
  foreach (['tools-mjml-api-key.txt', 'anthropic-api-key.txt'] as $datei) {
    $roh = $o !== '' && is_readable("$o/$datei") ? (string)file_get_contents("$o/$datei") : '';
    if (preg_match('~sk-ant-[A-Za-z0-9_-]{20,}~', $roh, $m)) return $m[0];
  }
  return preg_match('~sk-ant-[A-Za-z0-9_-]{20,}~', (string)getenv('ANTHROPIC_API_KEY'), $m) ? $m[0] : '';
}

// Geheimnis für die Sitzungs-Unterschrift: aus dem API-Schlüssel abgeleitet (kein zusätzliches Geheimnis nötig)
function sitzung_geheimnis(): string {
  $k = api_schluessel();
  return $k === '' ? '' : hash('sha256', $k . '|condooos-mjml-sitzung');
}

function sitzung_ausstellen(): void {
  $g = sitzung_geheimnis();
  if ($g === '') return;
  $nutzlast = (time() + SITZUNG_DAUER) . '.' . bin2hex(random_bytes(12));
  $wert = $nutzlast . '.' . hash_hmac('sha256', $nutzlast, $g);
  setcookie(SITZUNG_COOKIE, $wert, [
    'expires' => time() + SITZUNG_DAUER, 'path' => dirname($_SERVER['SCRIPT_NAME'] ?? '/') ?: '/',
    'secure' => !ist_lokal(), 'httponly' => true, 'samesite' => 'Lax',
  ]);
}

// Gibt die Sitzungs-ID zurück (für das Limit pro Nutzer) oder '' wenn ungültig
function sitzung_pruefen(): string {
  $g = sitzung_geheimnis();
  $wert = (string)($_COOKIE[SITZUNG_COOKIE] ?? '');
  if ($g === '' || substr_count($wert, '.') !== 2) return '';
  [$ablauf, $zufall, $sig] = explode('.', $wert);
  if (!hash_equals(hash_hmac('sha256', "$ablauf.$zufall", $g), $sig)) return '';
  if ((int)$ablauf < time()) return '';
  return $zufall;
}
