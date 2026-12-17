<?php
/**
 * Getter für die Module der Seite «Über mich»: Memory und Kompetenzen.
 */

// -> Icons, die im Memory zur Auswahl stehen (Schlüssel => Name im Backend)
function memory_icon_options(): array
{
    return [
        'camera' => 'Kamera',
        'bike' => 'Velo / Bike',
        'mountain' => 'Berg',
        'bowl' => 'Essen / Schüssel',
        'film' => 'Film',
        'heart' => 'Herz',
        'star' => 'Stern',
    ];
}

// -> Standard-Facts, falls im Backend nichts erfasst ist
function get_memory_default_pairs(): array
{
    return [
        ['label' => 'Kamera', 'fact' => 'Sony-Liebhaberin', 'icon' => 'camera'],
        ['label' => 'Hobby', 'fact' => 'Biken, Freeriden, Klettern', 'icon' => 'bike'],
        ['label' => 'Mag ich nicht', 'fact' => 'Curry', 'icon' => 'bowl'],
    ];
}

// -> Standard-Intro unter dem Memory-Titel
const MEMORY_DEFAULT_TEXT = "Weil’s spielerisch mehr Spass macht…\nFinde die Paare und lerne mich kennen.";

// -> Intro-Text in zwei Teile trennen: Einstieg (gross, mit Marker) und Aufforderung (violette Pille).
//    Getrennt wird beim ersten Zeilenumbruch, sonst direkt nach «…» bzw. «...».
function get_memory_intro(string $text): array
{
    $text = trim($text) ?: MEMORY_DEFAULT_TEXT;

    $parts = preg_split('/\R/u', $text, 2);
    if (count($parts) < 2) {
        $parts = preg_split('/(?<=…|\.\.\.)\s*/u', $text, 2);
    }

    return [
        'lead' => trim($parts[0]),
        'cta' => trim($parts[1] ?? ''),
    ];
}

// -> Paare fürs Memory aufbereiten: Bild laden, Icon prüfen, Standardwerte einsetzen
function get_memory_pairs(array $pairs): array
{
    $pairs = array_values(array_filter($pairs, fn($p) => !empty($p['label']) && !empty($p['fact'])));
    if (empty($pairs)) {
        $pairs = get_memory_default_pairs();
    }

    $icons = memory_icon_options();
    return array_map(function ($pair) use ($icons) {
        $image = !empty($pair['image']) ? get_media_by_id($pair['image'], 's') : false;
        return [
            'label' => $pair['label'],
            'fact' => $pair['fact'],
            'icon' => isset($icons[$pair['icon'] ?? '']) ? $pair['icon'] : 'star',
            'image' => ($image && ($image['type'] ?? '') === 'image') ? $image : false,
        ];
    }, array_slice($pairs, 0, 3));
}

// -> Kompetenzen, Standardliste falls leer
function get_competency_items(array $items): array
{
    $items = array_values(array_filter($items, fn($i) => !empty($i['title'])));
    if (!empty($items)) {
        return $items;
    }
    return array_map(fn($title) => ['title' => $title, 'description' => ''], [
        'Kamera',
        'Schnitt',
        'Colorgrading',
        'WordPress',
        'Pagebuilder',
    ]);
}

// -> Bis zu 3 Fotos aus der Mediathek (leer = keine Fotos)
function get_competency_images(array $ids): array
{
    $images = [];
    foreach (array_slice($ids, 0, 3) as $id) {
        $image = get_media_by_id($id, 'm');
        if ($image && ($image['type'] ?? '') === 'image') {
            $images[] = $image;
        }
    }
    return $images;
}

// -> SVG-Icon fürs Memory ausgeben (Linien in currentColor)
function memory_icon_svg(string $icon): string
{
    $paths = [
        'camera' => '<path d="M8 18h8l3-5h10l3 5h8v20H8z"/><circle cx="24" cy="27" r="7"/><path d="M35 22h2"/>',
        'bike' => '<circle cx="12" cy="32" r="7"/><circle cx="36" cy="32" r="7"/><path d="M12 32l7-13h12l5 13M19 19l5 13h-12M24 32l7-13M17 15h6M29 14h5l-3 5"/>',
        'mountain' => '<path d="M4 38l14-22 8 12 5-7 13 17z"/><path d="M14 22l4 3 4-3"/>',
        'bowl' => '<path d="M6 24h36a18 14 0 0 1-36 0z"/><path d="M16 38h16"/><path d="M18 18c-2-3 2-5 0-8M24 18c-2-3 2-5 0-8M30 18c-2-3 2-5 0-8"/>',
        'film' => '<rect x="6" y="12" width="36" height="24" rx="2"/><path d="M6 18h36M6 30h36M12 12v6M18 12v6M30 12v6M36 12v6M12 30v6M18 30v6M30 30v6M36 30v6"/>',
        'heart' => '<path d="M24 40S7 30 7 18a8.5 8.5 0 0 1 17-2 8.5 8.5 0 0 1 17 2c0 12-17 22-17 22z"/>',
        'star' => '<path d="M24 6l5.5 11.5 12.5 1.8-9 8.8 2.1 12.4L24 34.6l-11.1 5.9L15 28.1l-9-8.8 12.5-1.8z"/>',
    ];
    $path = $paths[$icon] ?? $paths['star'];
    return '<svg class="icon" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
}
