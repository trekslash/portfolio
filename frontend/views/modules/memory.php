<?php
$data = $args['data'];
$pairs = $data['pairs'];

// -> Jede Kategorie gibt es zweimal; gemischt wird im Browser (main.js)
$cards = [];
foreach ($pairs as $index => $pair) {
    $cards[] = ['pair' => $index] + $pair;
    $cards[] = ['pair' => $index] + $pair;
}
$uid = 'memory-' . wp_unique_id();
$intro = get_memory_intro($data['text'] ?? '');
?>

<section data-module="memory" aria-labelledby="<?= esc_attr($uid) ?>-title">
    <header class="intro">
        <?php if (!empty($data['eyebrow'])) : ?>
            <p class="eyebrow"><?= esc_html($data['eyebrow']) ?></p>
        <?php endif; ?>
        <h2 class="title" id="<?= esc_attr($uid) ?>-title"><?= esc_html($data['title'] ?: 'Memory') ?></h2>
        <div class="text">
            <!-- Einstieg: gross, mit Lime-Marker -->
            <p class="text-lead"><span class="marker"><?= esc_html($intro['lead']) ?></span></p>
            <?php if ($intro['cta']) : ?>
                <!-- Aufforderung: violette Pille mit Pfeil zu den Karten -->
                <p class="text-cta"><?= esc_html($intro['cta']) ?> <span class="arrow" aria-hidden="true">↓</span></p>
            <?php endif; ?>
        </div>
    </header>

    <div class="board" role="group" aria-label="Memory-Karten">
        <?php foreach ($cards as $index => $card) : ?>
            <button type="button" class="card" data-pair="<?= (int) $card['pair'] ?>" data-label="<?= esc_attr($card['label']) ?>" aria-label="Karte <?= $index + 1 ?>, verdeckt">
                <span class="card-inner">
                    <span class="card-back" aria-hidden="true">?</span>
                    <span class="card-front" aria-hidden="true">
                        <?php if ($card['image']) : ?>
                            <img class="card-image" src="<?= esc_url($card['image']['src']) ?>" alt="" loading="lazy">
                        <?php else : ?>
                            <?= memory_icon_svg($card['icon']) ?>
                        <?php endif; ?>
                        <span class="card-label"><?= esc_html($card['label']) ?></span>
                    </span>
                </span>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="facts">
        <h3 class="facts-title">Facts über mich</h3>
        <ul class="facts-list">
            <?php foreach ($pairs as $index => $pair) : ?>
                <li class="fact" data-pair="<?= (int) $index ?>">
                    <span class="fact-label"><?= esc_html($pair['label']) ?></span>
                    <span class="fact-text"><?= esc_html($pair['fact']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="status" role="status" aria-live="polite"></p>
        <button type="button" class="restart" hidden>Nochmal spielen</button>
    </div>
</section>
