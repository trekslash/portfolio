<?php
$data = $args['data'];
$title = $data['title'] ?: get_the_title();
?>

<section data-module="all_projects">
    <h1 class="title-white"><?= esc_html($title) ?></h1>
    <?php if (empty($data['selection'])) : ?>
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
