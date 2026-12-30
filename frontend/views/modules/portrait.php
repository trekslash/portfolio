<?php
$data = $args['data'];
$image = $data['image'];

// -> Ohne Bild wird das Modul nicht angezeigt
if (empty($image['src']) || $image['type'] !== 'image') {
    return;
}
?>

<section data-module="portrait">
    <div class="content">
        <p class="eyebrow"><?= esc_html($data['eyebrow']) ?></p>
        <h2 class="title"><?= esc_html($data['title']) ?></h2>
    </div>

    <figure class="photo">
        <img src="<?= esc_url($image['src']) ?>" alt="<?= esc_attr($image['alt']) ?>">
    </figure>
</section>
