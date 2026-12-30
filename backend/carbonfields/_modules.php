<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// → Konfiguration der verschiedenen Module
Container::make('post_meta', 'Module')
    ->where('post_type', '=', 'page')
    ->add_fields([
        Field::make('complex', 'modules', 'Module')

            // → hero_front
            ->add_fields('hero_front', 'Hero Startseite', [
                Field::make('textarea', 'eyebrow', 'Eyebrow'),
                Field::make('text', 'title', 'Titel')->set_required(),
                // Laufschrift unter dem Titel (läuft endlos über das Bild)
                Field::make('text', 'marquee', 'Laufschrift')
                    ->set_default_value('Fotografie • Film • Webdesign')
                    ->set_help_text('Läuft unter dem Titel über das Bild. Leer lassen = Standardtext.'),
                Field::make('select', 'marquee-direction', 'Laufrichtung')
                    ->set_options([
                        'left'  => 'Nach links (wie im Beispielvideo)',
                        'right' => 'Nach rechts',
                    ]),
                Field::make('textarea', 'subline', 'Subline'),
                Field::make('image', 'image', 'Bild')->set_required(),
            ])


            // → approach
            ->add_fields('approach', 'Ansatz', [
                Field::make('text', 'eyebrow', 'Eyebrow'),
                Field::make('textarea', 'title', 'Titel')
                    ->set_help_text('Zeilenumbruch = neue Zeile im Titel')
                    ->set_required(),
                Field::make('complex', 'items', 'Einträge')
                    ->setup_labels(['plural_name' => 'Einträge', 'singular_name' => 'Eintrag'])
                    ->add_fields([
                        Field::make('text', 'title', 'Titel'),
                        Field::make('text', 'description', 'Beschreibung'),
                    ]),
                Field::make('textarea', 'text', 'Text'),
            ])


            // → overview_projects
            ->add_fields('overview_projects', 'Übersicht Projekte', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('association', 'selection', 'Auswahl Projekte')
                    ->set_types([
                        [
                            'type' => 'post',
                            'post_type' => 'project',
                        ]
                    ]),
                Field::make('association', 'all-projects-page', 'Seite für «Alle Projekte»-Button')
                    ->set_help_text('Leer lassen = Seite mit der Adresse /projekte wird verlinkt')
                    ->set_max(1)
                    ->set_types([
                        [
                            'type' => 'post',
                            'post_type' => 'page',
                        ]
                    ]),
            ])


            // → all_projects
            ->add_fields('all_projects', 'Alle Projekte', [
                Field::make('text', 'title', 'Titel')
                    ->set_help_text('Leer lassen = Seitentitel'),
                Field::make('textarea', 'text', 'Text rechts')
                    ->set_help_text('Optionaler kurzer Text neben dem Titel'),
            ])


            // → portrait (Über mich: Portrait links, Eyebrow und Titel rechts)
            ->add_fields('portrait', 'Portrait', [
                Field::make('text', 'eyebrow', 'Eyebrow')
                    ->set_help_text('Leer lassen = «Über mich»'),
                Field::make('text', 'title', 'Titel')
                    ->set_help_text('Leer lassen = «Hei, ich bin Nathalie»'),
                Field::make('image', 'image', 'Bild')
                    ->set_required()
                    ->set_help_text('Wird gleich gross wie das Bild auf der Startseite und in Schwarzweiss angezeigt.'),
            ])


            // → memory (Über mich: Memory-Spiel mit Facts)
            ->add_fields('memory', 'Memory', [
                Field::make('textarea', 'text', 'Text')
                    ->set_help_text('Kurze Anleitung über den Karten, z. B. «Finde die Paare und lerne mich kennen.»'),
                Field::make('complex', 'pairs', 'Paare (Facts)')
                    ->set_help_text('Genau 3 Paare = 6 Karten. Leer lassen = Standard-Facts (Kamera, Hobby, Mag ich nicht).')
                    ->setup_labels(['plural_name' => 'Paare', 'singular_name' => 'Paar'])
                    ->set_max(3)
                    ->add_fields([
                        Field::make('text', 'label', 'Kategorie')
                            ->set_help_text('Steht auf der Karte, z. B. «Kamera»')
                            ->set_required(),
                        Field::make('text', 'fact', 'Fact')
                            ->set_help_text('Erscheint, wenn das Paar gefunden ist, z. B. «Sony-Liebhaberin»')
                            ->set_required(),
                        Field::make('select', 'icon', 'Icon')
                            ->set_options(memory_icon_options()),
                        Field::make('image', 'image', 'Bild statt Icon (optional)'),
                    ]),
            ])


            // → competencies (Über mich: Kompetenzen mit 3 Fotos)
            ->add_fields('competencies', 'Kompetenzen', [
                Field::make('text', 'eyebrow', 'Eyebrow'),
                Field::make('textarea', 'title', 'Titel')
                    ->set_help_text('Zeilenumbruch = neue Zeile im Titel'),
                Field::make('textarea', 'text', 'Text'),
                Field::make('complex', 'items', 'Kompetenzen')
                    ->set_help_text('Leer lassen = Kamera, Schnitt, Colorgrading, WordPress, Pagebuilder')
                    ->setup_labels(['plural_name' => 'Kompetenzen', 'singular_name' => 'Kompetenz'])
                    ->add_fields([
                        Field::make('text', 'title', 'Kompetenz')->set_required(),
                        Field::make('text', 'description', 'Beschreibung (optional)'),
                    ]),
                Field::make('media_gallery', 'images', 'Fotos')
                    ->set_type(['image'])
                    ->set_help_text('3 Fotos aus der Mediathek, das Querformat zuerst.'),
            ])


            // → contact (Über mich: Kontaktformular, Anker #kontakt für die Bialetti im Header)
            ->add_fields('contact', 'Kontaktformular', [
                Field::make('text', 'eyebrow', 'Eyebrow'),
                Field::make('textarea', 'title', 'Titel')
                    ->set_help_text('Zeilenumbruch = neue Zeile im Titel. Leer lassen = «Lass uns reden.»'),
                Field::make('textarea', 'text', 'Text'),
                Field::make('text', 'recipient', 'Empfänger-E-Mail')
                    ->set_help_text('Leer lassen = ' . CONTACT_DEFAULT_RECIPIENT),
            ])


            // → cta_contact (Startseite: grosser Kontakt-Aufruf nach der Projektübersicht)
            ->add_fields('cta_contact', 'Kontakt-CTA', [
                Field::make('text', 'eyebrow', 'Eyebrow')
                    ->set_default_value('Hast du eine Idee?')
                    ->set_help_text('Leer lassen = «Hast du eine Idee?»'),
                Field::make('text', 'title', 'Titel')
                    ->set_default_value("Let's go.")
                    ->set_help_text("Leer lassen = «Let's go.»"),
                Field::make('text', 'button', 'Button-Text')
                    ->set_default_value('Kontakt')
                    ->set_help_text('Leer lassen = «Kontakt». Der Button führt zum Kontaktformular (#kontakt).'),
            ])


            // → legal_text (Impressum & Datenschutz: Titel, dann beliebig viele Abschnitte)
            ->add_fields('legal_text', 'Rechtstext (Impressum, Datenschutz)', [
                Field::make('text', 'title', 'Titel')
                    ->set_help_text('Leer lassen = Seitentitel'),
                Field::make('complex', 'sections', 'Abschnitte')
                    ->set_help_text('Pro Zwischentitel einen Abschnitt hinzufügen. Die Reihenfolge lässt sich per Ziehen ändern.')
                    ->setup_labels(['plural_name' => 'Abschnitte', 'singular_name' => 'Abschnitt'])
                    ->add_fields([
                        Field::make('text', 'subtitle', 'Zwischentitel')
                            ->set_help_text('Leer lassen = nur Grundtext, z. B. für die Einleitung'),
                        Field::make('rich_text', 'text', 'Grundtext'),
                    ])
                    // Zwischentitel in der Kopfzeile anzeigen, damit man Abschnitte schnell findet
                    ->set_header_template('<%- subtitle ? subtitle : "Ohne Zwischentitel" %>'),
            ])
            // todo: add new modules here
            // → SETTINGS
            ->set_layout('tabbed-vertical')
    ]);

// -> Funktion, um die Module und die entsprechenden Templates auf der Seite zu laden
function render_modules (): void {
    $modules = carbon_get_the_post_meta('modules');
    if (empty($modules)) {
        return;
    }

    // -> Startseite: "Ansatz" immer vor, "Kontakt-CTA" immer nach "Übersicht Projekte" anzeigen
    if (is_front_page()) {
        $modules = order_front_page_modules($modules);
    }

    foreach ($modules as $module) {
        // -> Modifiziere die Daten des Moduls, falls nötig, basierend auf dem Modultyp
        switch ($module['_type']) {
            case 'example':
                $module['image'] = get_media_by_id($module['image'], 'full');
                break;
            case 'hero_front':
                $module['image'] = get_media_by_id($module['image']);
                // Laufschrift: ohne Eingabe gilt der Standardtext
                $module['marquee'] = trim($module['marquee'] ?? '') ?: 'Fotografie • Film • Webdesign';
                $module['marquee-direction'] = ($module['marquee-direction'] ?? '') === 'right' ? 'right' : 'left';
                // Klick auf die Laufschrift führt zur Seite «Alle Projekte» (/projekte)
                $module['marquee-url'] = get_all_projects_url();
                break;
            case 'overview_projects':
                $module['selection'] = array_map(function($item) {
                    return (int) $item['id'];
                }, $module['selection']);
                $module['all-projects-url'] = get_all_projects_url($module['all-projects-page'] ?? []);
                break;
            case 'all_projects':
                $module['selection'] = get_all_project_ids();
                break;
            case 'portrait':
                // Leere Felder: Standardtexte verwenden
                $module['eyebrow'] = trim($module['eyebrow'] ?? '') ?: 'Über mich';
                $module['title'] = trim($module['title'] ?? '') ?: 'Hei, ich bin Nathalie';
                $module['image'] = get_media_by_id($module['image'] ?? 0, 'l');
                break;
            case 'memory':
                $module['pairs'] = get_memory_pairs($module['pairs'] ?? []);
                break;
            case 'competencies':
                $module['items'] = get_competency_items($module['items'] ?? []);
                $module['images'] = get_competency_images($module['images'] ?? []);
                break;
            case 'contact':
                $module['status'] = get_contact_status();
                break;
            case 'cta_contact':
                // Leere Felder: Standardtexte verwenden
                $module['eyebrow'] = trim($module['eyebrow'] ?? '') ?: 'Hast du eine Idee?';
                $module['title'] = trim($module['title'] ?? '') ?: "Let's go.";
                $button = trim($module['button'] ?? '');
                // Alter Standardtext «Kontakt aufnehmen» wird zu «Kontakt»
                $module['button'] = ($button === '' || $button === 'Kontakt aufnehmen') ? 'Kontakt' : $button;
                // Ziel: Seite mit dem Kontaktformular (gleich wie die Bialetti im Header)
                $module['url'] = get_contact_url();
                break;
            case 'legal_text':
                $module['title'] = trim($module['title'] ?? '') ?: get_the_title();
                // Ganz leere Abschnitte nicht anzeigen
                $module['sections'] = array_filter($module['sections'] ?? [], function($section) {
                    return trim($section['subtitle'] ?? '') !== '' || trim($section['text'] ?? '') !== '';
                });
                break;
                // todo: add data modifications for modules here as a new case
        }
        // -> Laden des Templates basierend auf dem Modultyp und weitergeben der Daten
        get_template_part(
            'frontend/views/modules/' . $module['_type'],
            null,
            [
                'data' => $module
            ]
        );
    }
}

// -> Verschiebt alle "approach"-Module direkt vor das erste "overview_projects"-Modul
function order_front_page_modules (array $modules): array {
    $modules = move_cta_after_overview($modules);
    $approach = array_values(array_filter($modules, fn($m) => $m['_type'] === 'approach'));
    if (empty($approach)) {
        return $modules;
    }
    $rest = array_values(array_filter($modules, fn($m) => $m['_type'] !== 'approach'));
    $index = array_search('overview_projects', array_column($rest, '_type'), true);
    if ($index === false) {
        return $modules;
    }
    array_splice($rest, $index, 0, $approach);
    return $rest;
}

// -> Verschiebt alle "cta_contact"-Module direkt hinter das letzte "overview_projects"-Modul
function move_cta_after_overview (array $modules): array {
    $cta = array_values(array_filter($modules, fn($m) => $m['_type'] === 'cta_contact'));
    if (empty($cta)) {
        return $modules;
    }
    $rest = array_values(array_filter($modules, fn($m) => $m['_type'] !== 'cta_contact'));
    $types = array_column($rest, '_type');
    $last = array_search('overview_projects', array_reverse($types, true), true);
    if ($last === false) {
        return $modules;
    }
    array_splice($rest, $last + 1, 0, $cta);
    return $rest;
}
