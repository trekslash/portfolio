<?php
$menu = get_menu_by_slug('legal');
$mail = 'nathalie@nathalietschanz.ch';
$vimeo = 'https://vimeo.com/user242395071';
$linkedin = 'https://www.linkedin.com/in/nathalie-tschanz-316830221';
?>

<footer data-layout="footer">
    <a class="footer-mail" href="mailto:<?= $mail ?>"><?= $mail ?></a>

    <div class="footer-bottom">
        <p class="footer-copyright">&copy; Nathalie Tschanz <?= date('Y') ?></p>
        <nav class="nav-container" aria-label="Footer">
            <ul class="nav">
                <li class="nav-item">
                    <a href="<?= $vimeo ?>" target="_blank" rel="noopener">Vimeo</a>
                </li>
                <li class="nav-item">
                    <a href="<?= $linkedin ?>" target="_blank" rel="noopener">LinkedIn</a>
                </li>
                <?php foreach ($menu as $item) : ?>
                    <li class="nav-item">
                        <a target="<?= $item['target'] ?>" href="<?= $item['url'] ?>">
                            <?= $item['title'] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</footer>
