# condooOS MJML Studio

Converter (E-Mail-HTML → builder-taugliches MJML per Claude) und Drag-and-drop-Mail-Builder.
Live: https://tools.condoo.io/mjml/ – lädt nur als iframe in https://app.condoo.io.

- `index.php` – Einstieg: Einbettungs-Schutz (frame-ancestors + Sec-Fetch-Dest), stellt Sitzungs-Cookie aus, liefert `inc/app.html`.
- `api/convert.php` – Claude-Aufruf; Regeln liegen hier, Tageslimits pro Sitzung und gesamt.
- `inc/` – Seite, Sperrseite, Helfer (per .htaccess gesperrt).
- Auf dem Server, NICHT im Repo: `<vhost>/private/tools-mjml-api-key.txt` (sonst `anthropic-api-key.txt`).
- Lokal testen: Ordner als `/mjml` unter einem Wurzelordner verlinken, `php -S localhost:8771`, Test-Schlüssel in `.privat/`.
