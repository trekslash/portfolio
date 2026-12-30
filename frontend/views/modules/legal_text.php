<?php
$data = $args['data'];
// -> Der Grundtext kommt aus dem Editor: Absätze, Listen, Links und Fettschrift sind erlaubt
?>

<section data-module="legal_text">
    <h1 class="title"><?= esc_html($data['title']) ?></h1>

    <?php foreach ($data['sections'] as $section) : ?>
        <div class="section">
            <?php if (!empty($section['subtitle'])) : ?>
                <h2 class="subtitle"><?= esc_html($section['subtitle']) ?></h2>
            <?php endif; ?>
            <div class="text"><?= wp_kses_post(wpautop($section['text'] ?? '')) ?></div>
        </div>
    <?php endforeach; ?>
</section>
