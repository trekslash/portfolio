<?php
$data = $args['data'];
?>

<section data-module="hero_front">
    <img class="image" src="<?= $data['image']['src'] ?>" alt="<?= $data['image']['alt'] ?>">

    <div class="content">
        <?php if (!empty($data['eyebrow'])) : ?>
            <p class="eyebrow"><?= $data['eyebrow'] ?></p>
        <?php endif; ?>
        <h1 class="title"><?= $data['title'] ?></h1>
    </div>

    <?php
    // Laufschrift: Der Text steht in zwei gleichen Gruppen hintereinander.
    // Die CSS-Animation schiebt die Spur um genau eine Gruppe weiter,
    // dann beginnt sie von vorn – so sieht man keinen Sprung.
    $marquee = esc_html($data['marquee']);
    ?>
    <p class="marquee" data-direction="<?= esc_attr($data['marquee-direction']) ?>">
        <span class="visually-hidden"><?= $marquee ?></span>
        <span class="track" aria-hidden="true">
            <?php for ($group = 0; $group < 2; $group++) : ?>
                <span class="group">
                    <?php for ($i = 0; $i < 3; $i++) : ?>
                        <span class="item"><?= $marquee ?></span>
                    <?php endfor; ?>
                </span>
            <?php endfor; ?>
        </span>
    </p>

    <?php if ($data['subline']) : ?>
        <p class="subline"><?= $data['subline'] ?></p>
    <?php endif; ?>

    <a class="scroll" href="#content" aria-label="Nach unten scrollen">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 4v16M5 13l7 7 7-7"/>
        </svg>
    </a>
</section>