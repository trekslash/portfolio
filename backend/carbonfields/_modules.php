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

    // -> Startseite: "Ansatz" immer vor "Übersicht Projekte" anzeigen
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
