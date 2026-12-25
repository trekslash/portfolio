<?php
$data = $args['data'];
$image = $data['image'];

// -> Ohne Bild wird das Modul nicht angezeigt
if (empty($image['src']) || $image['type'] !== 'image') {
    return;
}

$has_content = !empty($data['eyebrow']) || !empty($data['title']) || !empty($data['text']);
?>

<section data-module="portrait"<?= $has_content ? '' : ' class="only-photo"' ?>>
    <?php if ($has_content) : ?>
        <div class="content">
            <?php if (!empty($data['eyebrow'])) : ?>
                <p class="eyebrow"><?= esc_html($data['eyebrow']) ?></p>
            <?php endif; ?>

            <?php if (!empty($data['title'])) : ?>
                <h2 class="title"><?= nl2br(esc_html($data['title'])) ?></h2>
            <?php endif; ?>

            <?php if (!empty($data['text'])) : ?>
                <p class="text"><?= nl2br(esc_html($data['text'])) ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <figure class="photo">
        <img src="<?= esc_url($image['src']) ?>" alt="<?= esc_attr($image['alt']) ?>">
    </figure>
</section>
