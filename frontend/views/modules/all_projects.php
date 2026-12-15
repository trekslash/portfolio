<?php
$data = $args['data'];
$title = $data['title'] ?: get_the_title();
$count = count($data['selection']);

// -> Filter nach Projekttyp (Werte aus dem Feld «Projekttyp» der Projekte)
$filters = [
    'all' => 'Alle',
    'video' => 'Film',
    'fotografie' => 'Fotografie',
    'webdesign' => 'Web',
];
?>

<section data-module="all_projects">
    <header class="intro">
        <h1 class="title"><?= esc_html($title) ?><sup class="count">[<?= $count ?>]</sup></h1>
        <?php if (!empty($data['text'])) : ?>
            <p class="text"><?= nl2br(esc_html($data['text'])) ?></p>
        <?php endif; ?>
        <?php if ($count) : ?>
            <div class="filter" role="group" aria-label="Projekte filtern">
                <?php foreach ($filters as $value => $label) : ?>
                    <button type="button" data-filter="<?= esc_attr($value) ?>" aria-pressed="<?= $value === 'all' ? 'true' : 'false' ?>"><?= esc_html($label) ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </header>

    <?php if (!$count) : ?>
        <p class="empty">Noch keine Projekte veröffentlicht.</p>
    <?php else : ?>
        <div class="projects">
            <?php foreach ($data['selection'] as $project_id) : ?>
                <?php
                get_template_part(
                    'frontend/views/teaser/project',
                    null,
                    [
                        'id' => $project_id
                    ]
                );
                ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
