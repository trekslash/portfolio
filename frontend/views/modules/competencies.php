<?php
$data = $args['data'];
$images = $data['images'];
?>

<section data-module="competencies"<?= empty($images) ? ' class="no-photos"' : '' ?>>
    <div class="content">
        <?php if (!empty($data['eyebrow'])) : ?>
            <p class="eyebrow"><?= esc_html($data['eyebrow']) ?></p>
        <?php endif; ?>

        <h2 class="title"><?= nl2br(esc_html($data['title'] ?: 'Kompetenzen')) ?></h2>

        <?php if (!empty($data['text'])) : ?>
            <p class="text"><?= nl2br(esc_html($data['text'])) ?></p>
        <?php endif; ?>

        <ol class="items">
            <?php foreach ($data['items'] as $item) : ?>
                <li class="item">
                    <span class="item-title"><?= esc_html($item['title']) ?></span>
                    <?php if (!empty($item['description'])) : ?>
                        <span class="item-description"><?= esc_html($item['description']) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>

    <?php if (!empty($images)) : ?>
        <div class="photos photos--<?= count($images) ?>">
            <?php foreach ($images as $index => $image) : ?>
                <figure class="photo photo--<?= $index + 1 ?>">
                    <img src="<?= esc_url($image['src']) ?>" alt="<?= esc_attr($image['alt']) ?>" loading="lazy">
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
