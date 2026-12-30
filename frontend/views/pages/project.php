<?php
$project = get_project_by_id(get_the_ID());
$related_ids = get_related_project_ids(get_the_ID());
?>

<main data-layout="project" data-project-type="<?= esc_attr($project['type']) ?>">
    <section class="hero">
        <h1><?= esc_html($project['title']) ?></h1>
        <h3><?= esc_html($project['lead']) ?></h3>

        <div class="project-info">
                <div class="project-info__item">
                    <h4>Kund:in</h4>
                    <h6><?= esc_html($project['client']) ?></h6>
                </div>

                <div class="project-info__item">
                    <h4>Services</h4>
                     <h6 class="category">
                     <?php foreach ($project['project_categories'] as $category) : ?>
                     <span class="category-item"><?= esc_html($category) ?></span>
                    <?php endforeach; ?>
                    </h6>
                </div>

                <div class="project-info__item">
                    <h4>Jahr</h4>
                    <h6><?= esc_html($project['year']) ?></h6>
                </div>
        </div>
    </section>

    <div class="project-header">
        <?php get_template_part('frontend/views/modules/media', null, ['media' => $project['image-main']]); ?>
    </div>

    <section class="project-intro">
        <div class="project-intro__left">
            <p class="eyebrow">Das Resultat</p>
            <h2><?= esc_html($project['subtitel']) ?></h2>

            <?php if ($project['type'] === 'webdesign' && !empty($project['link-extern'])) : ?>
                <a class="button" href="<?= esc_url($project['link-extern']) ?>" target="_blank" rel="noopener">
                    Website besuchen
                    <!-- dünner Pfeil wie im Kontakt-CTA -->
                    <svg class="button-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 12h16M13 5l7 7-7 7"/>
                    </svg>
                </a>
            <?php endif; ?>
        </div>

        <div class="project-intro__right">
            <div class="project-intro__item">
                <h4>Challenge</h4>
                <p><?= esc_html($project['challenge_text']) ?></p>
            </div>

            <div class="project-intro__item">
                <h4>Fokus</h4>
                <p><?= esc_html($project['focus_text']) ?></p>
            </div>
        </div>
    </section>

    <?php
    // Fotografie und Webdesign: Bilder als Masonry-Galerie
    $gallery = match ($project['type']) {
        'fotografie' => $project['gallery'],
        'webdesign' => $project['web_images'],
        default => [],
    };
    ?>
    <?php if ($gallery) : ?>
        <section class="project-gallery project-gallery--<?= esc_attr($project['type']) ?>" aria-label="Galerie">
            <?php foreach ($gallery as $image) : ?>
                <figure class="project-gallery__item">
                    <img src="<?= esc_url($image['src']) ?>" alt="<?= esc_attr($image['alt']) ?>" loading="lazy">
                </figure>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if ($project['type'] === 'video' && $project['vimeo_embed']) : ?>
        <section class="project-video">
            <iframe
                src="<?= esc_url($project['vimeo_embed']) ?>"
                title="<?= esc_attr($project['title']) ?> – Video"
                allow="autoplay; fullscreen; picture-in-picture"
                allowfullscreen
                loading="lazy"></iframe>
        </section>
    <?php endif; ?>

    <?php if ($project['type'] === 'video' && $project['bts']) : ?>
        <section class="project-bts">
            <?php foreach ($project['bts'] as $i => $bts) : ?>
                <figure class="project-bts__item project-bts__item--<?= $i === 0 ? 'large' : 'small' ?>">
                    <img src="<?= esc_url($bts['image']['src']) ?>" alt="<?= esc_attr($bts['image']['alt']) ?>" loading="lazy">
                    <?php if (!empty($bts['caption'])) : ?>
                        <figcaption><?= sprintf('%02d', $i + 1) ?> / <?= esc_html($bts['caption']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <section class="output">
        <p class="eyebrow">Output</p>
        <h2><?= esc_html($project['output_text']) ?></h2>
    </section>

    <?php if ($related_ids) : ?>
        <section class="project-next">
            <p class="eyebrow"><?= count($related_ids) > 1 ? 'Weitere Projekte' : 'Nächstes Projekt' ?></p>
            <div class="project-next__list">
                <?php foreach ($related_ids as $related_id) : ?>
                    <?php $related = get_project_by_id($related_id); ?>
                    <a class="project-next__link" href="<?= esc_url($related['link']) ?>">
                        <div class="project-next__media">
                            <?php get_template_part('frontend/views/modules/media', null, ['media' => $related['image-main']]); ?>
                        </div>
                        <h2><?= esc_html($related['title']) ?></h2>
                        <?php if ($related['project_categories']) : ?>
                            <h5><?= esc_html(implode(', ', $related['project_categories'])) ?></h5>
                        <?php endif; ?>
                        <span class="button">
                            Projekt ansehen
                            <!-- dünner Pfeil wie im Kontakt-CTA -->
                            <svg class="button-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 12h16M13 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>
