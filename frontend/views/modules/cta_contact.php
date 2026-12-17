<?php
$data = $args['data'];
?>

<section data-module="cta_contact" aria-labelledby="cta-contact-title">
    <p class="eyebrow"><?= esc_html($data['eyebrow']) ?></p>
    <h2 class="title" id="cta-contact-title"><?= esc_html($data['title']) ?></h2>
    <!-- E-Mail-Zeile: Klick öffnet das Mailprogramm -->
    <a class="mail" href="mailto:<?= esc_attr($data['email']) ?>">
        <span class="mail-text"><?= esc_html($data['email']) ?></span>
        <span class="mail-arrow" aria-hidden="true">→</span>
    </a>
</section>
