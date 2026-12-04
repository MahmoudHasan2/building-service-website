<?php
declare(strict_types=1);

/** Admin: eigene Seiten (/seite/<adresse>). */
function ctl_pages(): void
{
    if (is_post()) {
        q('DELETE FROM pages WHERE id=?', [(int) post('id')]);
        flash('Seite gelöscht.');
        redirect('/admin/pages');
    }
    $rows = q_all('SELECT * FROM pages ORDER BY id');
    admin_page('Eigene Seiten', 'pages', function () use ($rows) { ?>
<p class="lead">Zusätzliche Seiten anlegen. Damit eine Seite im Menü erscheint, unter „Navigation“ die Adresse /seite/&lt;Adresse&gt; hinzufügen.</p>
<div class="toolbar"><a class="btn btn-primary" href="/admin/pages/edit"><?= icon('plus', '', 18) ?><span>Seite hinzufügen</span></a></div>
<ul class="rows">
  <?php foreach ($rows as $p): ?>
    <li class="row<?= $p['active'] ? '' : ' is-off' ?>">
      <div class="row-main"><strong><?= e($p['title']) ?></strong><small>/seite/<?= e($p['slug']) ?><?= $p['active'] ? '' : ' · ausgeblendet' ?></small></div>
      <div class="row-actions">
        <a class="btn btn-ghost btn-sm" href="/admin/pages/edit?id=<?= (int) $p['id'] ?>"><?= icon('edit', '', 16) ?><span>Bearbeiten</span></a>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><?= confirm_button('Löschen', 'Seite wirklich löschen?') ?></form>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
<?php if (!$rows): ?><div class="empty"><p>Noch keine eigenen Seiten.</p></div><?php endif;
    });
}

function ctl_page_edit(): void
{
    $id = (int) get('id');
    $p = $id ? q_one('SELECT * FROM pages WHERE id=?', [$id]) : null;
    if ($id && !$p) { flash('Seite nicht gefunden.', 'err'); redirect('/admin/pages'); }
    $p ??= ['id' => 0, 'slug' => '', 'title' => '', 'intro' => '', 'body' => '', 'media_id' => null, 'seo_title' => '', 'seo_description' => '', 'active' => 1];
    $errors = [];
    if (is_post()) {
        foreach (['title', 'intro', 'body', 'seo_title', 'seo_description'] as $k) $p[$k] = post($k);
        $p['active'] = post('active') === '1' ? 1 : 0;
        $p['media_id'] = ctype_digit(post('media_id')) && media_row((int) post('media_id')) ? (int) post('media_id') : null;
        $p['slug'] = slugify(post('slug') !== '' ? post('slug') : $p['title']);
        if ($p['title'] === '' || mb_strlen($p['title']) > 120) $errors[] = 'Bitte geben Sie einen Titel an (max. 120 Zeichen).';
        if (mb_strlen($p['body']) > 20000) $errors[] = 'Der Text ist zu lang.';
        if (q_one('SELECT id FROM pages WHERE slug=? AND id<>?', [$p['slug'], (int) $p['id']])) $errors[] = 'Diese Adresse wird bereits verwendet.';
        if (!$errors) {
            $v = [$p['slug'], $p['title'], $p['intro'], $p['body'], $p['media_id'], $p['seo_title'], $p['seo_description'], $p['active'], now()];
            if ($p['id']) q('UPDATE pages SET slug=?,title=?,intro=?,body=?,media_id=?,seo_title=?,seo_description=?,active=?,updated_at=? WHERE id=?', [...$v, $p['id']]);
            else q('INSERT INTO pages (slug,title,intro,body,media_id,seo_title,seo_description,active,updated_at) VALUES (?,?,?,?,?,?,?,?,?)', $v);
            flash('Seite gespeichert.');
            redirect('/admin/pages');
        }
    }
    admin_page($p['id'] ? 'Seite bearbeiten' : 'Seite hinzufügen', 'pages', function () use ($p, $errors) {
        if ($errors): ?><div class="flash flash-err" role="alert"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="post" class="card">
          <?= csrf_field() ?>
          <div class="form-grid">
            <?= field_input('title', 'text', 'Titel', (string) $p['title'], ['required' => true, 'max' => 120]) ?>
            <?= field_input('slug', 'text', 'Adresse (URL)', (string) $p['slug'], ['help' => 'Leer = automatisch aus dem Titel.']) ?>
            <?= field_input('intro', 'textarea', 'Einleitung', (string) $p['intro'], ['wide' => true, 'rows' => 2]) ?>
            <?= field_input('body', 'textarea', 'Inhalt', (string) $p['body'], ['wide' => true, 'rows' => 14, 'help' => 'Leerzeile = neuer Absatz.']) ?>
            <?= field_input('media_id', 'image', 'Bild (optional)', (string) ($p['media_id'] ?? ''), ['wide' => true]) ?>
            <?= field_input('seo_title', 'text', 'SEO-Titel', (string) $p['seo_title'], ['max' => 120]) ?>
            <?= field_input('seo_description', 'textarea', 'SEO-Beschreibung', (string) $p['seo_description'], ['rows' => 2, 'max' => 320]) ?>
            <div class="field"><label class="check"><input type="checkbox" name="active" value="1"<?= $p['active'] ? ' checked' : '' ?>><span>Auf der Website anzeigen</span></label></div>
          </div>
          <?= form_actions('Seite speichern', '<a class="btn btn-ghost" href="/admin/pages">Abbrechen</a>') ?>
        </form>
        <?php
    });
}
