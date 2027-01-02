<?php
$menu = get_menu_by_slug('main');
$logo = get_globals_logo();
$current_path = untrailingslashit(strtok($_SERVER['REQUEST_URI'] ?? '/', '?'));
?>

<header data-layout="header">
    <a class="logo-link" href="<?= esc_url(home_url('/')) ?>" aria-label="Zur Startseite">
        <img class="logo" src="<?= $logo['src'] ?>" alt="<?= $logo['alt'] ?>">
    </a>
    <button type="button" class="burger" aria-label="Menü" aria-expanded="false" aria-controls="main-menu">
        <span></span>
        <span></span>
        <span></span>
    </button>
    <nav class="nav-container" id="main-menu">
        <ul class="nav">
            <?php foreach ($menu as $item) : ?>
                <?php $is_current = untrailingslashit((string) wp_parse_url($item['url'], PHP_URL_PATH)) === $current_path; ?>
                <li class="nav-item<?= $is_current ? ' is-current' : '' ?>">
                    <a target="<?= $item['target'] ?>" href="<?= $item['url'] ?>"<?= $is_current ? ' aria-current="page"' : '' ?>>
                        <?= $item['title'] ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <!-- Bialetti: Blase wird in main.js ein-/ausgeblendet, Klick führt zum Kontaktformular -->
    <a class="bialetti" href="<?= esc_url(get_contact_url()) ?>" aria-label="Bialetti näh? Zum Kontaktformular">
        <img src="<?= get_template_directory_uri() ?>/frontend/assets/images/bialetti.png" alt="" width="168" height="240">
        <span class="bialetti__bubble" aria-hidden="true">Bialetti näh?</span>
    </a>
</header>