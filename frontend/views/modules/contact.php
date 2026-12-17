<?php
$data = $args['data'];
$status = $data['status'];

// -> Meldungen nach dem Absenden (siehe backend/contact/index.php)
$messages = [
    'gesendet' => 'Danke! Deine Nachricht ist angekommen, ich melde mich bald.',
    'unvollstaendig' => 'Bitte fülle Name, E-Mail und Nachricht aus.',
    'fehler' => 'Ups, das hat nicht geklappt. Schreib mir gerne direkt an ' . CONTACT_DEFAULT_RECIPIENT . '.',
];
?>

<section data-module="contact" id="kontakt" aria-labelledby="kontakt-title">
    <div class="intro">
        <?php if (!empty($data['eyebrow'])) : ?>
            <p class="eyebrow"><?= esc_html($data['eyebrow']) ?></p>
        <?php endif; ?>
        <h2 class="title" id="kontakt-title"><?= nl2br(esc_html($data['title'] ?: 'Lass uns reden.')) ?></h2>
        <?php if (!empty($data['text'])) : ?>
            <p class="text"><?= nl2br(esc_html($data['text'])) ?></p>
        <?php endif; ?>
    </div>

    <form class="form" method="post" action="<?= esc_url(admin_url('admin-post.php')) ?>">
        <?php if ($status) : ?>
            <p class="message message--<?= $status === 'gesendet' ? 'success' : 'error' ?>" role="status">
                <?= esc_html($messages[$status]) ?>
            </p>
        <?php endif; ?>

        <!-- Versteckte Felder: welche Aktion, welche Seite, Sicherheits-Token -->
        <input type="hidden" name="action" value="<?= CONTACT_ACTION ?>">
        <input type="hidden" name="page_id" value="<?= (int) get_the_ID() ?>">
        <?php wp_nonce_field(CONTACT_ACTION, 'contact_nonce'); ?>

        <div class="field">
            <label for="kontakt-name">Name</label>
            <input type="text" id="kontakt-name" name="name" autocomplete="name" required>
        </div>

        <div class="field">
            <label for="kontakt-email">E-Mail</label>
            <input type="email" id="kontakt-email" name="email" autocomplete="email" required>
        </div>

        <div class="field field--full">
            <label for="kontakt-message">Nachricht</label>
            <textarea id="kontakt-message" name="message" rows="6" required></textarea>
        </div>

        <!-- Honeypot gegen Spam-Bots: für Menschen unsichtbar, bitte leer lassen -->
        <div class="field field--honeypot" aria-hidden="true">
            <label for="kontakt-website">Website</label>
            <input type="text" id="kontakt-website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" class="submit">Nachricht senden</button>
    </form>
</section>
