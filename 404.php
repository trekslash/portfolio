<?php get_header() ?>
<?php get_template_part('frontend/views/layout/header') ?>
<main data-page="404">
    <h1>Seite nicht gefunden</h1>
    <p>Diese Seite gibt es leider nicht.</p>
    <a href="<?= esc_url(home_url('/')) ?>">Zur Startseite</a>
</main>
<?php get_template_part('frontend/views/layout/footer') ?>
<?php get_footer() ?>
