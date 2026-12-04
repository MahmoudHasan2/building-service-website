<?php
declare(strict_types=1);

/**
 * Database migrations. SQLite `PRAGMA user_version` tracks the applied version.
 * To change the schema: append a NEW migration to $migrations (never edit an old one).
 */

function password_algo(): string|int
{
    return defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
}

function migrate(): void
{
    $pdo = db();
    $current = (int) $pdo->query('PRAGMA user_version')->fetchColumn();

    $migrations = [
        1 => function (PDO $pdo): void {
            $pdo->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                must_change INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL,
                last_login TEXT
            );
            CREATE TABLE login_attempts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                ip TEXT NOT NULL,
                username TEXT,
                created_at INTEGER NOT NULL
            );
            CREATE INDEX idx_login_attempts ON login_attempts (ip, created_at);
            CREATE TABLE settings (
                key TEXT PRIMARY KEY,
                value TEXT NOT NULL DEFAULT '',
                updated_at TEXT
            );
            CREATE TABLE media (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                file TEXT NOT NULL UNIQUE,         -- base name without size suffix/extension, e.g. 3f9a..
                ext TEXT NOT NULL,                  -- original-size extension: jpg|png|webp
                orig_name TEXT,
                alt TEXT NOT NULL DEFAULT '',
                width INTEGER NOT NULL DEFAULT 0,
                height INTEGER NOT NULL DEFAULT 0,
                bytes INTEGER NOT NULL DEFAULT 0,
                variants TEXT NOT NULL DEFAULT '', -- comma separated widths of generated -<w>.webp files
                created_at TEXT NOT NULL
            );
            CREATE TABLE services (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                title TEXT NOT NULL,
                short TEXT NOT NULL DEFAULT '',
                description TEXT NOT NULL DEFAULT '',
                benefits TEXT NOT NULL DEFAULT '',  -- one benefit per line
                icon TEXT NOT NULL DEFAULT 'home',
                media_id INTEGER REFERENCES media(id) ON DELETE SET NULL,
                seo_title TEXT NOT NULL DEFAULT '',
                seo_description TEXT NOT NULL DEFAULT '',
                sort INTEGER NOT NULL DEFAULT 0,
                active INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            );
            CREATE TABLE gallery_categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                slug TEXT NOT NULL UNIQUE,
                sort INTEGER NOT NULL DEFAULT 0
            );
            CREATE TABLE gallery_images (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                category_id INTEGER REFERENCES gallery_categories(id) ON DELETE SET NULL,
                media_id INTEGER NOT NULL REFERENCES media(id) ON DELETE CASCADE,
                title TEXT NOT NULL DEFAULT '',
                description TEXT NOT NULL DEFAULT '',
                sort INTEGER NOT NULL DEFAULT 0,
                visible INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL
            );
            CREATE TABLE inquiries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                first_name TEXT NOT NULL,
                last_name TEXT NOT NULL,
                email TEXT NOT NULL,
                phone TEXT NOT NULL DEFAULT '',
                subject TEXT NOT NULL,
                message TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'new',   -- new|progress|done|archived
                is_read INTEGER NOT NULL DEFAULT 0,
                mail_status TEXT NOT NULL DEFAULT 'pending', -- pending|sent|failed
                ip TEXT NOT NULL DEFAULT '',
                created_at TEXT NOT NULL,
                object_address TEXT NOT NULL DEFAULT '',
                desired_date TEXT NOT NULL DEFAULT '',
                photos TEXT NOT NULL DEFAULT ''
            );
            CREATE INDEX idx_inquiries_status ON inquiries (status, created_at);
            CREATE TABLE inquiry_attempts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                ip TEXT NOT NULL,
                created_at INTEGER NOT NULL
            );
            CREATE TABLE nav_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                area TEXT NOT NULL,                 -- header|footer|legal
                label TEXT NOT NULL,
                url TEXT NOT NULL,
                sort INTEGER NOT NULL DEFAULT 0,
                visible INTEGER NOT NULL DEFAULT 1
            );
            CREATE TABLE page_seo (
                page_key TEXT PRIMARY KEY,
                title TEXT NOT NULL DEFAULT '',
                description TEXT NOT NULL DEFAULT '',
                keywords TEXT NOT NULL DEFAULT '',
                canonical TEXT NOT NULL DEFAULT '',
                og_title TEXT NOT NULL DEFAULT '',
                og_description TEXT NOT NULL DEFAULT '',
                og_media_id INTEGER REFERENCES media(id) ON DELETE SET NULL,
                noindex INTEGER NOT NULL DEFAULT 0
            );
            CREATE TABLE testimonials (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                text TEXT NOT NULL,
                place TEXT NOT NULL DEFAULT '',
                sort INTEGER NOT NULL DEFAULT 0,
                visible INTEGER NOT NULL DEFAULT 1
            );
            CREATE TABLE pages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                title TEXT NOT NULL,
                intro TEXT NOT NULL DEFAULT '',
                body TEXT NOT NULL DEFAULT '',
                media_id INTEGER REFERENCES media(id) ON DELETE SET NULL,
                seo_title TEXT NOT NULL DEFAULT '',
                seo_description TEXT NOT NULL DEFAULT '',
                active INTEGER NOT NULL DEFAULT 1,
                updated_at TEXT NOT NULL
            );
            CREATE TABLE page_views (
                day TEXT NOT NULL,
                path TEXT NOT NULL,
                views INTEGER NOT NULL DEFAULT 0,
                PRIMARY KEY (day, path)
            );
            ");

            /* ---- initial admin: must change password on first login ---- */
            $initial = env('ADMIN_INITIAL_PASSWORD') ?: bin2hex(random_bytes(12));
            $st = $pdo->prepare('INSERT INTO users (username, password_hash, must_change, created_at) VALUES (?,?,1,?)');
            $st->execute(['admin', password_hash((string) $initial, password_algo()), now()]);

            /* ---- navigation ---- */
            $nav = $pdo->prepare('INSERT INTO nav_items (area,label,url,sort,visible) VALUES (?,?,?,?,1)');
            $items = [
                ['header', 'Start', '/'], ['header', 'Leistungen', '/leistungen'],
                ['header', 'Galerie', '/galerie'], ['header', 'Kontakt', '/kontakt'],
                ['footer', 'Start', '/'], ['footer', 'Leistungen', '/leistungen'],
                ['footer', 'Galerie', '/galerie'], ['footer', 'Kontakt', '/kontakt'],
                ['legal', 'Impressum', '/impressum'], ['legal', 'Datenschutz', '/datenschutz'],
            ];
            foreach ($items as $i => [$a, $l, $u]) {
                $nav->execute([$a, $l, $u, $i]);
            }

            /* ---- gallery categories (empty until real photos are uploaded) ---- */
            $cat = $pdo->prepare('INSERT INTO gallery_categories (name,slug,sort) VALUES (?,?,?)');
            foreach ([['Gebäudereinigung', 'reinigung'], ['Garten & Außenanlagen', 'garten'], ['Trockenbau & Montage', 'trockenbau']] as $i => [$n, $s]) {
                $cat->execute([$n, $s, $i]);
            }

            /* ---- services ---- */
            $svc = $pdo->prepare('INSERT INTO services (slug,title,short,description,benefits,icon,sort,active,created_at,updated_at) VALUES (?,?,?,?,?,?,?,1,?,?)');
            $t = now();
            foreach (default_services() as $i => $s) {
                $svc->execute([$s['slug'], $s['title'], $s['short'], $s['description'], $s['benefits'], $s['icon'], $i, $t, $t]);
            }

            /* ---- SEO defaults per page ---- */
            $seo = $pdo->prepare('INSERT INTO page_seo (page_key,title,description,keywords) VALUES (?,?,?,?)');
            foreach (default_page_seo() as $k => $v) {
                $seo->execute([$k, $v[0], $v[1], $v[2]]);
            }
        },

        /* ---- 2: Bauleistungen as main services; company is not a GmbH ---- */
        2 => function (PDO $pdo): void {
            $pdo->exec("ALTER TABLE services ADD COLUMN grp TEXT NOT NULL DEFAULT ''");
            $pdo->exec('UPDATE services SET sort = sort + 10');
            $t = now();
            $ins = $pdo->prepare("INSERT OR IGNORE INTO services (slug,title,short,description,benefits,icon,sort,active,grp,created_at,updated_at) VALUES (?,?,?,?,?,?,?,1,'bau',?,?)");
            $upd = $pdo->prepare("UPDATE services SET title=?, short=?, benefits=?, sort=0, grp='bau', updated_at=? WHERE slug='akustik-trockenbau'");
            $upd->execute(['Trockenbau & Gipskarton', 'Gipskartonplatten, Trennwände, abgehängte Decken und Akustikbau.',
                "Montage von Gipskartonplatten\nNichttragende Trockenbau-Trennwände\nWand- und Deckenverkleidungen\nAbgehängte Decken\nAkustik- und Innenausbauarbeiten", $t]);
            foreach (bau_services() as $i => $s) {
                $ins->execute([$s['slug'], $s['title'], $s['short'], $s['description'], $s['benefits'], $s['icon'], $i + 1, $t, $t]);
            }

            foreach (['settings' => ['value'], 'page_seo' => ['title', 'description']] as $table => $cols) {
                foreach ($cols as $c) {
                    $pdo->exec("UPDATE $table SET $c = REPLACE($c, ' GmbH', '') WHERE $c LIKE '%Objektbetreuung GmbH%'");
                }
            }
            $seo = $pdo->prepare('UPDATE page_seo SET title=?, description=? WHERE page_key=?');
            foreach (['home', 'leistungen'] as $k) {
                [$title, $desc] = bau_page_seo()[$k];
                $seo->execute([$title, $desc, $k]);
            }
            $pdo->exec("INSERT INTO settings (key,value,updated_at) VALUES ('email','info@example.com',datetime('now'))
                ON CONFLICT(key) DO UPDATE SET value=excluded.value WHERE settings.value=''");
        },
    ];

    foreach ($migrations as $version => $fn) {
        if ($version <= $current) {
            continue;
        }
        $pdo->beginTransaction();
        try {
            $fn($pdo);
            $pdo->exec('PRAGMA user_version = ' . (int) $version);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}

function default_services(): array
{
    return [
        ['slug' => 'hausmeisterservice-objektbetreuung', 'icon' => 'wrench',
         'title' => 'Hausmeisterservice & Objektbetreuung',
         'short' => 'Zuverlässige Betreuung für Wohn- und Gewerbeobjekte.',
         'description' => "Wir kümmern uns als Hausmeisterservice um Ihre Immobilie – regelmäßig, aufmerksam und mit einem festen Ansprechpartner.\n\nVon der Objektkontrolle bis zu kleineren Pflegearbeiten: So bleibt Ihr Gebäude gepflegt und Sie werden entlastet.",
         'benefits' => "Hausmeisterservice\nObjektbetreuung\nRegelmäßige Kontrollgänge\nKleinere Pflege- und Instandhaltungsarbeiten"],
        ['slug' => 'gebaeudereinigung', 'icon' => 'broom',
         'title' => 'Gebäudereinigung',
         'short' => 'Unterhalts-, Treppenhaus-, Büro-, Glas- und Grundreinigung.',
         'description' => "Saubere Räume machen den ersten Eindruck. Wir reinigen Wohnhäuser, Büros und gewerbliche Objekte gründlich und termintreu.\n\nOb einmalige Grundreinigung oder regelmäßige Unterhaltsreinigung – Umfang und Intervall stimmen wir mit Ihnen ab.",
         'benefits' => "Unterhaltsreinigung\nTreppenhausreinigung\nBüroreinigung\nGlas- und Fensterreinigung\nGrundreinigung"],
        ['slug' => 'fahrzeugpflege', 'icon' => 'car',
         'title' => 'Fahrzeugreinigung & Fahrzeugpflege',
         'short' => 'Innen- und Außenreinigung, Polster, Aufbereitung und Lackpflege.',
         'description' => "Wir reinigen und pflegen Kraftfahrzeuge innen und außen – für private Fahrzeuge ebenso wie für Firmenfahrzeuge.\n\nUnsere Fahrzeugaufbereitung umfasst Lackpflege ohne zulassungspflichtige Lackier- oder Karosseriearbeiten.",
         'benefits' => "Innen- und Außenreinigung von Kraftfahrzeugen\nInnenraumreinigung\nPolster- und Teppichreinigung\nFahrzeugaufbereitung\nLackpflege"],
        ['slug' => 'garten-landschaftspflege', 'icon' => 'leaf',
         'title' => 'Garten- & Landschaftspflege',
         'short' => 'Rasenmähen, Heckenpflege, Unkraut- und Laubentfernung.',
         'description' => 'Gepflegte Grünflächen werten jedes Objekt auf. Wir übernehmen die Garten- und Grünanlagenpflege einmalig oder im festen Turnus.',
         'benefits' => "Grünanlagenpflege\nRasenmähen\nHecken- und Strauchpflege\nUnkrautbeseitigung\nLaubentfernung"],
        ['slug' => 'grundstuecks-aussenanlagenpflege', 'icon' => 'tree',
         'title' => 'Grundstücks- & Außenanlagenpflege',
         'short' => 'Pflege von Grundstücken, Wegen, Höfen und Außenflächen.',
         'description' => 'Wir halten Ihre Außenanlagen in Ordnung – vom Eingangsbereich über Wege und Höfe bis zu Stellflächen.',
         'benefits' => "Grundstückspflege\nPflege der Außenanlagen\nWege, Höfe und Stellflächen\nEinmalig oder regelmäßig"],
        ['slug' => 'winterdienst', 'icon' => 'snow',
         'title' => 'Winterdienst',
         'short' => 'Räumen und Streuen für sichere Wege im Winter.',
         'description' => "Damit Wege und Zugänge auch bei Schnee und Glätte nutzbar bleiben, übernehmen wir den Winterdienst für Ihr Objekt.\n\nUmfang und Flächen stimmen wir vor der Saison mit Ihnen ab.",
         'benefits' => "Schneeräumung\nStreuen bei Glätte\nGehwege und Zugänge\nAbstimmung vor Saisonbeginn"],
        ['slug' => 'entruempelung', 'icon' => 'trash',
         'title' => 'Entrümpelungs- & Aufräumarbeiten',
         'short' => 'Wir räumen auf und schaffen wieder Platz.',
         'description' => 'Keller, Dachboden, Wohnung oder Gewerbefläche: Wir entrümpeln und räumen auf – nach Absprache und ohne Aufwand für Sie.',
         'benefits' => "Entrümpelungsarbeiten\nAufräumarbeiten\nKeller, Dachboden und Garage\nPrivate und gewerbliche Objekte"],
        ['slug' => 'moebelmontage', 'icon' => 'box',
         'title' => 'Möbelmontage & Möbelaufbau',
         'short' => 'Wir montieren und bauen Ihre Möbel fachgerecht auf.',
         'description' => 'Neue Möbel, Umzug oder Büroausstattung: Wir übernehmen Aufbau und Montage sorgfältig und zügig.',
         'benefits' => "Möbelaufbau\nMöbelmontage\nFür Wohnung und Büro\nSorgfältiger Umgang mit Ihrem Eigentum"],
        ['slug' => 'akustik-trockenbau', 'icon' => 'building',
         'title' => 'Akustik- & Trockenbau',
         'short' => 'Trennwände, Gipskarton, abgehängte Decken und Innenausbau.',
         'description' => "Wir gestalten Innenräume neu – mit Trockenbau- und Akustiklösungen.\n\nAlle Arbeiten führen wir im handwerksrechtlich zulässigen Umfang aus.",
         'benefits' => "Montage nichttragender Trockenbau-Trennwände\nGipskartonverkleidungen\nAbgehängte Decken\nInnenausbauarbeiten"],
        ['slug' => 'instandhaltung', 'icon' => 'wrench',
         'title' => 'Kleinreparaturen & Instandhaltung',
         'short' => 'Kleinere hausmeisterliche Pflege- und Instandhaltungsarbeiten.',
         'description' => 'Oft sind es die kleinen Dinge, die liegen bleiben. Wir erledigen kleinere hausmeisterliche Pflege- und Instandhaltungsarbeiten rund um Ihr Objekt.',
         'benefits' => "Kleinere Instandhaltungsarbeiten\nPflegearbeiten am Objekt\nSchnelle Abstimmung\nAlles aus einer Hand"],
    ];
}

function bau_services(): array
{
    return [
        ['slug' => 'daemmarbeiten', 'icon' => 'home',
         'title' => 'Dämmarbeiten & Dämmplatten',
         'short' => 'Montage von Dämmplatten an Wänden, Decken und im Innenausbau.',
         'description' => "Eine gute Dämmung verbessert das Raumklima und hilft, Energie und Lärm zu reduzieren. Wir montieren Dämmplatten im Rahmen von Ausbau und Sanierung.\n\nAlle Arbeiten führen wir im handwerksrechtlich zulässigen Umfang aus.",
         'benefits' => "Montage von Dämmplatten\nDämmung bei Trockenbauwänden\nDämmung von Decken und Dachschrägen\nVorbereitung für den weiteren Ausbau"],
        ['slug' => 'sanierung-instandsetzung', 'icon' => 'wrench',
         'title' => 'Sanierung & Instandsetzung von Gebäuden',
         'short' => 'Reparatur und Wiederherstellung beschädigter Gebäude und Räume.',
         'description' => "Beschädigte Wände, Decken oder Räume bringen wir wieder in Ordnung – nach Wasserschäden, Abnutzung oder anderen Schäden.\n\nWir sehen uns den Schaden an und stimmen den Umfang mit Ihnen ab. Alle Arbeiten führen wir im handwerksrechtlich zulässigen Umfang aus.",
         'benefits' => "Reparatur beschädigter Wände und Decken\nInstandsetzung nach Gebäudeschäden\nAusbesserungs- und Wiederherstellungsarbeiten\nWartung und Instandhaltung von Gebäuden"],
    ];
}

/** key => [title, description] */
function bau_page_seo(): array
{
    return [
        'home' => ['DALZONE | Bauleistungen & Gebäudeservice', 'DALZONE: Trockenbau, Gipskarton, Dämmarbeiten und Gebäudesanierung sowie Hausmeisterservice, Reinigung, Gartenpflege und Winterdienst. Jetzt anfragen.'],
        'leistungen' => ['Bauleistungen & Gebäudeservice | DALZONE', 'Alle Leistungen von DALZONE: Trockenbau, Dämmung, Sanierung, Objektbetreuung, Reinigung, Außenanlagenpflege, Entrümpelung und Montage.'],
    ];
}

/** key => [title, description, keywords] */
function default_page_seo(): array
{
    return [
        'home' => ['DALZONE | Gebäudeservice, Reinigung & Objektbetreuung', 'DALZONE: Hausmeisterservice, Gebäudereinigung, Gartenpflege, Winterdienst, Entrümpelung, Möbelmontage und Trockenbau. Alles aus einer Hand. Jetzt anfragen.', 'Hausmeisterservice, Gebäudereinigung, Objektbetreuung, Gartenpflege, Winterdienst, Trockenbau'],
        'leistungen' => ['Unsere Leistungen | DALZONE Gebäudeservice', 'Alle Leistungen von DALZONE: Objektbetreuung, Reinigung, Fahrzeugpflege, Garten- und Außenanlagenpflege, Entrümpelung, Montage und Trockenbau.', ''],
        'galerie' => ['Galerie | DALZONE Gebäudeservice', 'Einblicke in Arbeiten von DALZONE.', ''],
        'kontakt' => ['Kontakt & Anfrage | DALZONE Gebäudeservice', 'Schreiben Sie DALZONE: unverbindliche Anfrage zu Reinigung, Objektbetreuung, Gartenpflege, Montage und Trockenbau.', ''],
        'impressum' => ['Impressum | DALZONE', 'Impressum der DALZONE Gebäudeservice & Objektbetreuung GmbH.', ''],
        'datenschutz' => ['Datenschutzerklärung | DALZONE', 'Informationen zur Verarbeitung personenbezogener Daten.', ''],
    ];
}
