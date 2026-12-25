<?php
$data = $args['data'];
?>

<section data-module="overview_projects">
    <h2 class="title"><?= esc_html($data['title']) ?></h2>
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

        <?php if (!empty($data['all-projects-url'])) : ?>
            <div><a class="button" href="<?= esc_url($data['all-projects-url']) ?>">
                Alle Projekte
                <span aria-hidden="true">→</span>
            </a>
            </div>
        <?php endif; ?>
    </div>
</section>