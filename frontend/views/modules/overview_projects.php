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
            <div>
                <a class="button" href="<?= esc_url($data['all-projects-url']) ?>" aria-label="Alle Projekte ansehen">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 4v16M4 12h16"/>
                    </svg>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>