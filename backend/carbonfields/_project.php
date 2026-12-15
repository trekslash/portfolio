<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Felder, die nur bei einem bestimmten Projekttyp angezeigt werden
$only_for = fn(string $type): array => [['field' => 'project-type', 'value' => $type]];

Container::make('post_meta', 'Projekt')
    ->where('post_type', '=', 'project')
    ->add_fields([
        // -> Allgemein (alle Projekttypen)
        Field::make('select', 'project-type', 'Projekttyp')
            ->set_options([
                'fotografie' => 'Fotografie',
                'video' => 'Video',
                'webdesign' => 'Webdesign',
            ])
            ->set_default_value('fotografie')
            ->set_help_text('Bestimmt, welche Medienfelder unten erscheinen und wie die Projektseite aufgebaut ist.')
            ->set_required(),
        Field::make('textarea', 'lead', 'Lead')->set_required(),
        Field::make('text', 'client', 'Kund:in')->set_required(),
        Field::make('text', 'year', 'Jahr')->set_required(),
        Field::make('file', 'image-main', 'Headerbild / Headervideo (Teaser)')
            ->set_type(['image', 'video'])
            ->set_help_text('Fotografie und Webdesign: Headerbild. Video: kurzes Teaser-Video (mp4), läuft stumm im Loop. Wird auch in der Projektübersicht verwendet.')
            ->set_required(),
        Field::make('textarea', 'subtitel', 'Subtitel')->set_required(),
        Field::make('textarea', 'challenge-text', 'Challenge – Text')->set_required(),
        Field::make('textarea', 'focus-text', 'Fokus – Text')->set_required(),

        // -> Fotografie
        Field::make('media_gallery', 'gallery', 'Galerie (Masonry)')
            ->set_type(['image'])
            ->set_help_text('Bilder in beliebigen Formaten, sie werden als Masonry-Raster angezeigt. Reihenfolge per Drag & Drop.')
            ->set_conditional_logic($only_for('fotografie')),

        // -> Video
        Field::make('text', 'vimeo-link', 'Video – Vimeo-Link')
            ->set_attribute('type', 'url')
            ->set_attribute('placeholder', 'https://vimeo.com/123456789')
            ->set_help_text('Link zum Video auf Vimeo. Auch nicht gelistete Links (vimeo.com/123456789/abcdef) funktionieren.')
            ->set_conditional_logic($only_for('video')),
        Field::make('image', 'bts-1', 'Behind the Scene 1')
            ->set_conditional_logic($only_for('video')),
        Field::make('text', 'bts-1-caption', 'Behind the Scene 1 Bildlegende')
            ->set_conditional_logic($only_for('video')),
        Field::make('image', 'bts-2', 'Behind the Scene 2')
            ->set_conditional_logic($only_for('video')),
        Field::make('text', 'bts-2-caption', 'Behind the Scene 2 Bildlegende')
            ->set_conditional_logic($only_for('video')),

        // -> Webdesign
        Field::make('media_gallery', 'web-gallery', 'Webdesign – Bilder (Masonry)')
            ->set_type(['image'])
            ->set_help_text('Screenshots/Mockups der Website, werden als Masonry-Raster angezeigt. Reihenfolge per Drag & Drop.')
            ->set_conditional_logic($only_for('webdesign')),
        Field::make('text', 'link-extern', 'Link zur Website')
            ->set_attribute('type', 'url')
            ->set_attribute('placeholder', 'https://')
            ->set_help_text('Wird als Button «Website besuchen» angezeigt.')
            ->set_conditional_logic($only_for('webdesign')),

        // -> Abschluss (alle Projekttypen)
        Field::make('textarea', 'output-text', 'Output – Text')->set_required(),
        Field::make('association', 'related-project', 'Querverweis: weitere Projekte')
            ->set_types([['type' => 'post', 'post_type' => 'project']])
            ->set_max(PROJECT_RELATED_MAX)
            ->set_help_text('Optional, bis zu ' . PROJECT_RELATED_MAX . ' Projekte. Es werden immer mindestens ' . PROJECT_RELATED_MIN . ' angezeigt: Fehlende werden automatisch mit den nächsten Projekten ergänzt.'),
    ]);
