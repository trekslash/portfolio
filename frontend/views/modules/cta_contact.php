<?php
$data = $args['data'];
?>

<section data-module="cta_contact" aria-labelledby="cta-contact-title">
    <p class="eyebrow"><?= esc_html($data['eyebrow']) ?></p>
    <h2 class="title" id="cta-contact-title"><?= esc_html($data['title']) ?></h2>
    <!-- Button: führt zum Kontaktformular -->
    <a class="button" href="<?= esc_url($data['url']) ?>">
        <?= esc_html($data['button']) ?>
        <span class="button-arrow" aria-hidden="true">→</span>
    </a>
</section>
