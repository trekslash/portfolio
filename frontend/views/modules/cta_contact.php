<?php
$data = $args['data'];
?>

<section data-module="cta_contact" aria-labelledby="cta-contact-title">
    <p class="eyebrow"><?= esc_html($data['eyebrow']) ?></p>
    <h2 class="title" id="cta-contact-title"><?= esc_html($data['title']) ?></h2>
    <!-- Button: führt zum Kontaktformular -->
    <a class="button" href="<?= esc_url($data['url']) ?>">
        <?= esc_html($data['button']) ?>
        <!-- gleicher Pfeil wie im Hero, zeigt nach rechts -->
        <svg class="button-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 12h16M13 5l7 7-7 7"/>
        </svg>
    </a>
</section>
