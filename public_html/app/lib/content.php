<?php
declare(strict_types=1);

/**
 * Registry of every website setting that is editable in the admin dashboard.
 * Admin forms are generated from this registry; public templates read values with setting().
 *
 * Field types: text | textarea | url | email | image | color | select | bool | number
 * To add a new editable value: add it here (with a German default) and call setting('key') in a template.
 */
function registry(): array
{
    static $r = null;
    if ($r !== null) {
        return $r;
    }
    $r = [
        'company' => [
            'label' => 'Kontakt & Firma',
            'help' => 'Diese Angaben erscheinen im Kopf, Fuß, Kontaktbereich, Impressum und in den Suchmaschinen-Daten.',
            'fields' => [
                'company_name' => ['text', 'Firmenname', 'DALZONE'],
                'owner_name' => ['text', 'Geschäftsführer/in', ''],
                'phone_display' => ['text', 'Telefonnummer (Anzeige)', ''],
                'phone_href' => ['text', 'Telefonnummer (für Anruf-Link, nur Ziffern und +)', ''],
                'whatsapp_number' => ['text', 'WhatsApp-Nummer (internationales Format, nur Ziffern)', '', 'Beispiel: 4915750990473 (ohne + und ohne Leerzeichen).'],
                'whatsapp_text' => ['text', 'WhatsApp-Vorlagentext', 'Hallo DALZONE, ich habe eine Anfrage.'],
                'email' => ['email', 'E-Mail-Adresse', ''],
                'street' => ['text', 'Straße und Hausnummer', ''],
                'zip' => ['text', 'PLZ', ''],
                'city' => ['text', 'Ort', ''],
                'country' => ['text', 'Land', 'Deutschland'],
                'service_area' => ['text', 'Einsatzgebiet (Kurzform)', ''],
                'area_list' => ['textarea', 'Einsatzorte (ein Ort pro Zeile)', '', 'Leer lassen = Einsatzgebiet wird nicht angezeigt.'],
                'opening_hours' => ['textarea', 'Öffnungs- bzw. Erreichbarkeitszeiten (eine Zeile pro Eintrag)', '', 'Leer lassen = Bereich wird auf der Website nicht angezeigt.'],
                'social_facebook' => ['url', 'Facebook-URL', ''],
                'social_instagram' => ['url', 'Instagram-URL', ''],
                'social_tiktok' => ['url', 'TikTok-URL', ''],
                'social_youtube' => ['url', 'YouTube-URL', ''],
            ],
        ],
        'brand' => [
            'label' => 'Logo & Design',
            'help' => 'Änderungen wirken sofort auf der gesamten öffentlichen Website.',
            'fields' => [
                'logo' => ['image', 'Logo (für helle Hintergründe)', '', 'PNG/JPG/WebP. Leer = Standard-Logo.'],
                'logo_light' => ['image', 'Logo (für dunkle Hintergründe)', '', 'Leer = Original-Logo in heller Version.'],
                'favicon' => ['image', 'Favicon / Website-Symbol', '', 'Quadratisch, mindestens 192×192 Pixel. Leer = Standard-Symbol (Blitz aus dem Logo).'],
                'color_primary' => ['color', 'Primärfarbe (Aktionen, Buttons)', '#0B5FD0', 'Logo-Blau.'],
                'color_primary_dark' => ['color', 'Primärfarbe dunkel (Text auf hellem Grund, Hover)', '#0A479E', 'Mindestens 4,5:1 Kontrast zu Weiß, damit Text lesbar bleibt.'],
                'color_secondary' => ['color', 'Sekundärfarbe (dunkle Flächen)', '#0B1830', 'Dunkelblau.'],
                'color_accent' => ['color', 'Akzentfarbe', '#3D9BFF'],
                'color_bg' => ['color', 'Hintergrundfarbe', '#F3F6FA'],
                'color_surface' => ['color', 'Kartenfarbe', '#FFFFFF'],
                'color_text' => ['color', 'Textfarbe', '#141A24'],
                'font_display' => ['select', 'Schrift für Überschriften', 'barlow', '', ['barlow-condensed' => 'Barlow Condensed (Standard)', 'barlow' => 'Barlow', 'system' => 'Systemschrift']],
                'font_body' => ['select', 'Schrift für Fließtext', 'barlow', '', ['barlow' => 'Barlow (Standard)', 'system' => 'Systemschrift']],
                'btn_style' => ['select', 'Button-Stil', 'rounded', '', ['angled' => 'Angeschrägt ', 'square' => 'Eckig', 'rounded' => 'Abgerundet', 'pill' => 'Pillenform']],
            ],
        ],
        'home' => [
            'label' => 'Startseite',
            'help' => 'Alle Texte der Startseite.',
            'fields' => [
                'hero_title' => ['text', 'Hero: Überschrift', 'Alles aus einer Hand. Rund um Ihr Objekt.'],
                'hero_text' => ['textarea', 'Hero: Beschreibung', 'Trockenbau, Dämmung und Gebäudesanierung – dazu Hausmeisterservice, Reinigung, Außenanlagenpflege und Montage. Ein Ansprechpartner für alles.'],
                'hero_cta_primary' => ['text', 'Hero: Haupt-Button', 'Angebot anfragen'],
                'hero_cta_secondary' => ['text', 'Hero: zweiter Button', 'Leistungen ansehen'],
                'hero_image' => ['image', 'Hero: Foto (optional)', '', 'Nur echte Fotos der Firma verwenden. Leer = grafische Gestaltung ohne Foto.'],
                'hero_badge' => ['text', 'Hero: Hinweisfeld', 'Bauleistungen & Gebäudeservice'],
                'trust1_title' => ['text', 'Vorteil 1: Titel', 'Alles aus einer Hand'],
                'trust1_text' => ['text', 'Vorteil 1: Text', 'Ein Ansprechpartner für viele Gewerke.'],
                'trust2_title' => ['text', 'Vorteil 2: Titel', 'Transparente Angebote'],
                'trust2_text' => ['text', 'Vorteil 2: Text', 'Klar abgestimmter Leistungsumfang.'],
                'trust3_title' => ['text', 'Vorteil 3: Titel', 'Zuverlässig'],
                'trust3_text' => ['text', 'Vorteil 3: Text', 'Termintreu und sorgfältig.'],
                'trust4_title' => ['text', 'Vorteil 4: Titel', 'Flexibel'],
                'trust4_text' => ['text', 'Vorteil 4: Text', 'Einmalig oder regelmäßig.'],
                'bau_title' => ['text', 'Bauleistungen: Überschrift', 'Bauleistungen'],
                'bau_text' => ['textarea', 'Bauleistungen: Einleitung', 'Trockenbau mit Gipskarton, Dämmarbeiten sowie Reparatur und Instandsetzung beschädigter Gebäude.'],
                'services_title' => ['text', 'Leistungen: Überschrift', 'Gebäudeservice'],
                'services_text' => ['textarea', 'Leistungen: Einleitung', 'Gebäudepflege und Service – für Privatkunden, Vermieter, Hausverwaltungen und Unternehmen.'],
                'process_title' => ['text', 'Ablauf: Überschrift', 'So läuft Ihre Anfrage ab'],
                'step1_title' => ['text', 'Schritt 1: Titel', 'Anfrage'],
                'step1_text' => ['textarea', 'Schritt 1: Text', 'Sie schildern uns kurz Ihr Anliegen.'],
                'step2_title' => ['text', 'Schritt 2: Titel', 'Abstimmung'],
                'step2_text' => ['textarea', 'Schritt 2: Text', 'Wir klären Umfang, Objekt und Termin und erstellen ein Angebot.'],
                'step3_title' => ['text', 'Schritt 3: Titel', 'Ausführung'],
                'step3_text' => ['textarea', 'Schritt 3: Text', 'Unser Team erledigt die Arbeiten sorgfältig und termingerecht.'],
                'step4_title' => ['text', 'Schritt 4: Titel', 'Abnahme'],
                'step4_text' => ['textarea', 'Schritt 4: Text', 'Sie prüfen das Ergebnis – auf Wunsch betreuen wir Ihr Objekt dauerhaft.'],
                'why_title' => ['text', 'Vorteile: Überschrift', 'Warum DALZONE'],
                'why_text' => ['textarea', 'Vorteile: Einleitung', 'Für Privatkunden, Vermieter, Hausverwaltungen und Unternehmen.'],
                'why_list' => ['textarea', 'Vorteile: Liste (ein Punkt pro Zeile)', "Ein fester Ansprechpartner\nReinigung, Pflege und Montage aus einer Hand\nIndividuell abgestimmter Leistungsumfang\nSorgfältiger Umgang mit Ihrem Eigentum\nEinmalige Aufträge und regelmäßige Betreuung"],
                'about_title' => ['text', 'Über uns: Überschrift', 'Über uns'],
                'about_text' => ['textarea', 'Über uns: Text', "DALZONE Gebäudeservice & Objektbetreuung betreut Gebäude, Grundstücke und Fahrzeuge.\n\nUnser Anspruch: saubere Arbeit, klare Absprachen und verlässliche Termine."],
                'gallery_home_title' => ['text', 'Galerie-Vorschau: Überschrift', 'Einblicke in unsere Arbeit'],
                'testimonials_title' => ['text', 'Kundenstimmen: Überschrift', 'Was Kunden sagen'],
                'area_title' => ['text', 'Einsatzgebiet: Überschrift', 'Unser Einsatzgebiet'],
                'area_text' => ['textarea', 'Einsatzgebiet: Text', 'Fragen Sie uns einfach, ob wir auch Ihren Ort anfahren.'],
                'cta_title' => ['text', 'Abschluss: Überschrift', 'Ihr Objekt in guten Händen'],
                'cta_text' => ['textarea', 'Abschluss: Text', 'Beschreiben Sie uns kurz Ihr Vorhaben – wir melden uns bei Ihnen.'],
            ],
        ],
        'pages' => [
            'label' => 'Seitentexte',
            'help' => 'Überschriften und Einleitungen der Unterseiten.',
            'fields' => [
                'services_h1' => ['text', 'Leistungen: Hauptüberschrift (H1)', 'Unsere Leistungen'],
                'services_intro' => ['textarea', 'Leistungen: Einleitung', 'Bauleistungen und Gebäudeservice – ein Ansprechpartner.'],
                'gallery_h1' => ['text', 'Galerie: Hauptüberschrift (H1)', 'Galerie'],
                'gallery_intro' => ['textarea', 'Galerie: Einleitung', 'Einblicke in unsere Arbeit.'],
                'gallery_empty' => ['text', 'Galerie: Hinweis ohne Bilder', 'Hier erscheinen in Kürze Bilder unserer Arbeit.'],
                'contact_h1' => ['text', 'Kontakt: Hauptüberschrift (H1)', 'Kontakt'],
                'contact_intro' => ['textarea', 'Kontakt: Einleitung', 'Senden Sie uns Ihre Anfrage. Wir melden uns schnellstmöglich bei Ihnen.'],
                'contact_lead' => ['text', 'Kontakt: Überschrift Kontaktbereich', 'Wir sind für Sie da'],
                'form_title' => ['text', 'Kontaktformular: Überschrift', 'Schreiben Sie uns'],
                'form_success' => ['text', 'Kontaktformular: Erfolgsmeldung', 'Vielen Dank! Ihre Nachricht ist bei uns angekommen. Wir melden uns schnellstmöglich bei Ihnen.'],
                'map_title' => ['text', 'Karte: Überschrift', 'So finden Sie uns'],
                'impressum_extra' => ['textarea', 'Impressum: zusätzliche Angaben (z. B. USt-IdNr., nur wenn vorhanden)', '', 'Leer lassen, wenn es nichts zu ergänzen gibt. Bitte keine Angaben erfinden.'],
                'datenschutz_extra' => ['textarea', 'Datenschutz: zusätzliche Hinweise', '', 'Wird am Ende der Datenschutzerklärung angezeigt.'],
            ],
        ],
        'footer' => [
            'label' => 'Fußbereich',
            'help' => 'Texte im Footer. Die Links bearbeiten Sie unter „Navigation“.',
            'fields' => [
                'footer_logo' => ['image', 'Footer-Logo (optional)', '', 'Leer = helles Logo.'],
                'footer_text' => ['textarea', 'Footer-Text', 'Bauleistungen & Gebäudeservice. Alles aus einer Hand.'],
                'footer_copyright' => ['text', 'Copyright-Zeile', '© {year} DALZONE Gebäudeservice & Objektbetreuung', '{year} wird automatisch durch das aktuelle Jahr ersetzt.'],
            ],
        ],
        'seo' => [
            'label' => 'Allgemeine SEO-Einstellungen',
            'help' => 'Standardwerte für alle Seiten. Die Einstellungen pro Seite finden Sie unter „SEO“.',
            'fields' => [
                'site_title' => ['text', 'Website-Titel', 'DALZONE Gebäudeservice & Objektbetreuung'],
                'site_description' => ['textarea', 'Website-Beschreibung', 'Trockenbau, Dämmung, Gebäudesanierung, Hausmeisterservice, Reinigung, Gartenpflege und Winterdienst aus einer Hand.'],
                'default_lang' => ['text', 'Sprache (HTML-Attribut)', 'de'],
                'default_og_image' => ['image', 'Standard-Bild für soziale Netzwerke (Open Graph)', '', 'Empfohlen: 1200×630 Pixel. Leer = mitgeliefertes Standardbild.'],
                'schema_price_range' => ['text', 'Preisklasse für Suchmaschinen (optional)', ''],
                'robots_extra' => ['textarea', 'robots.txt: zusätzliche Zeilen', '', 'Wird an die automatisch erzeugte robots.txt angehängt.'],
                'head_note' => ['text', 'Google Search Console: Verifizierungs-Code (nur der Content-Wert)', ''],
            ],
        ],
    ];
    return $r;
}

/** Flat lookup: key => [type,label,default,help,options] */
function field_def(string $key): ?array
{
    static $flat = null;
    if ($flat === null) {
        $flat = [];
        foreach (registry() as $g) {
            foreach ($g['fields'] as $k => $d) {
                $flat[$k] = $d;
            }
        }
    }
    return $flat[$key] ?? null;
}

function all_settings(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (q_all('SELECT key, value FROM settings') as $row) {
            $cache[$row['key']] = $row['value'];
        }
    }
    return $cache;
}

/** Reads a setting; falls back to the registry default. */
function setting(string $key): string
{
    $all = all_settings();
    if (array_key_exists($key, $all)) {
        return $all[$key];
    }
    $def = field_def($key);
    return $def ? (string) $def[2] : '';
}

function save_setting(string $key, string $value): void
{
    q('INSERT INTO settings (key,value,updated_at) VALUES (?,?,?)
       ON CONFLICT(key) DO UPDATE SET value=excluded.value, updated_at=excluded.updated_at', [$key, $value, now()]);
}

/** Validates a raw value according to its field type. Returns [cleanValue|null, errorMessage|null]. */
function clean_field(string $key, string $raw): array
{
    $def = field_def($key);
    if (!$def) {
        return [null, 'Unbekanntes Feld.'];
    }
    $type = $def[0];
    $label = $def[1];
    $raw = trim($raw);
    switch ($type) {
        case 'color':
            if (!preg_match('/^#[0-9a-fA-F]{6}$/', $raw)) {
                return [null, "„{$label}“: bitte einen Hex-Farbwert wie #0B5FD0 angeben."];
            }
            return [strtoupper($raw), null];
        case 'email':
            if ($raw !== '' && !filter_var($raw, FILTER_VALIDATE_EMAIL)) {
                return [null, "„{$label}“: ungültige E-Mail-Adresse."];
            }
            return [$raw, null];
        case 'url':
            if ($raw !== '' && !preg_match('#^https?://#i', $raw)) {
                return [null, "„{$label}“: URL muss mit https:// beginnen."];
            }
            if ($raw !== '' && !filter_var($raw, FILTER_VALIDATE_URL)) {
                return [null, "„{$label}“: ungültige URL."];
            }
            return [$raw, null];
        case 'select':
            if (!isset($def[4][$raw])) {
                return [null, "„{$label}“: ungültige Auswahl."];
            }
            return [$raw, null];
        case 'image':
            if ($raw === '') {
                return ['', null];
            }
            if (!ctype_digit($raw) || !q_val('SELECT id FROM media WHERE id=?', [(int) $raw])) {
                return [null, "„{$label}“: Bild nicht gefunden."];
            }
            return [$raw, null];
        case 'number':
            return is_numeric($raw) ? [$raw, null] : [null, "„{$label}“: bitte eine Zahl angeben."];
        default:
            if (mb_strlen($raw) > 6000) {
                return [null, "„{$label}“: Text ist zu lang."];
            }
            if ($key === 'phone_href' && $raw !== '' && !preg_match('/^\+?[0-9]{6,20}$/', $raw)) {
                return [null, "„{$label}“: nur Ziffern und ein führendes + erlaubt."];
            }
            if ($key === 'whatsapp_number' && $raw !== '' && !preg_match('/^[0-9]{6,20}$/', $raw)) {
                return [null, "„{$label}“: nur Ziffern (ohne + und Leerzeichen)."];
            }
            return [$raw, null];
    }
}

/* ----------------------------------------------------------- derived */
function company_address_line(): string
{
    return implode(', ', array_filter([setting('street'), trim(setting('zip') . ' ' . setting('city'))]));
}

function has_phone(): bool
{
    return setting('phone_display') !== '' && setting('phone_href') !== '';
}

function has_whatsapp(): bool
{
    return setting('whatsapp_number') !== '';
}

function whatsapp_url(?string $text = null): string
{
    $n = preg_replace('/\D+/', '', setting('whatsapp_number')) ?? '';
    return 'https://wa.me/' . $n . '?text=' . rawurlencode($text ?? setting('whatsapp_text'));
}

function tel_url(): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', setting('phone_href'));
}

function nav_items(string $area): array
{
    return q_all('SELECT * FROM nav_items WHERE area=? AND visible=1 ORDER BY sort, id', [$area]);
}

function lines(string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/', $text) ?: []), fn($l) => $l !== ''));
}

function brand_css(): string
{
    $c = fn(string $k) => preg_match('/^#[0-9A-Fa-f]{6}$/', setting($k)) ? setting($k) : (string) field_def($k)[2];
    $display = match (setting('font_display')) {
        'barlow' => "'Barlow', system-ui, sans-serif",
        'system' => "system-ui, -apple-system, 'Segoe UI', sans-serif",
        default => "'Barlow Condensed', 'Barlow', system-ui, sans-serif",
    };
    $body = setting('font_body') === 'system' ? "system-ui, -apple-system, 'Segoe UI', sans-serif" : "'Barlow', system-ui, sans-serif";
    $btn = setting('btn_style');
    $clip = $btn === 'angled' ? 'polygon(0 0, 100% 0, calc(100% - 14px) 100%, 0 100%)' : 'none';
    $radius = match ($btn) { 'rounded' => '10px', 'pill' => '999px', default => '0' };
    return ':root{'
        . '--c-primary:' . $c('color_primary') . ';'
        . '--c-primary-dark:' . $c('color_primary_dark') . ';'
        . '--c-secondary:' . $c('color_secondary') . ';'
        . '--c-accent:' . $c('color_accent') . ';'
        . '--c-bg:' . $c('color_bg') . ';'
        . '--c-surface:' . $c('color_surface') . ';'
        . '--c-text:' . $c('color_text') . ';'
        . '--f-display:' . $display . ';'
        . '--f-body:' . $body . ';'
        . '--btn-clip:' . $clip . ';'
        . '--btn-radius:' . $radius . ';'
        . '}';
}
