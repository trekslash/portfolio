<?php
$data = $args['data'];
$image = $data['image'];

// -> Ohne Bild wird das Modul nicht angezeigt
if (empty($image['src']) || $image['type'] !== 'image') {
    return;
}
?>

<section data-module="portrait">
    <figure class="photo">
        <img src="<?= esc_url($image['src']) ?>" alt="<?= esc_attr($image['alt']) ?>">
    </figure>
</section>
