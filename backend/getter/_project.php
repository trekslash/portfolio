<?php

const PROJECT_TYPES = ['fotografie', 'video', 'webdesign'];
const PROJECT_RELATED_MIN = 2;
const PROJECT_RELATED_MAX = 3;

function get_project_by_id(int $id):array {
    $type = carbon_get_post_meta($id, 'project-type');

    // -> Bilder-Felder in Media-Arrays umwandeln, leere Felder überspringen
    $media = function (array $ids, string $size = 'l'): array {
        $items = [];
        foreach ($ids as $media_id) {
            if (empty($media_id)) continue;
            $item = get_media_by_id($media_id, $size);
            if (!empty($item['src'])) $items[] = $item;
        }
        return $items;
    };

    // → load project_category (get_the_terms gibt false/WP_Error zurück, wenn keine Kategorie gesetzt ist)
    $terms = get_the_terms($id, 'project_category');
    $project_categories = is_array($terms) ? wp_list_pluck($terms, 'name') : [];

    // → Behind the Scenes (Video)
    $bts = [];
    foreach ([1, 2] as $n) {
        $image = $media([carbon_get_post_meta($id, "bts-$n")]);
        if ($image) {
            $bts[] = [
                'image' => $image[0],
                'caption' => carbon_get_post_meta($id, "bts-$n-caption"),
            ];
        }
    }

    // → return data
    return [
        'id' => $id,
        'type' => in_array($type, PROJECT_TYPES, true) ? $type : '',
        'title' => get_the_title($id),
        'lead' => carbon_get_post_meta($id, 'lead'),
        'client' => carbon_get_post_meta($id, 'client'),
        'year' => carbon_get_post_meta($id, 'year'),
        'image-main' => get_media_by_id(carbon_get_post_meta($id, 'image-main'), 'l'),
        'subtitel' => carbon_get_post_meta($id, 'subtitel'),
        'challenge_text' => carbon_get_post_meta($id, 'challenge-text'),
        'focus_text' => carbon_get_post_meta($id, 'focus-text'),
        'output_text' => carbon_get_post_meta($id, 'output-text'),
        'link-extern' => carbon_get_post_meta($id, 'link-extern'),
        'gallery' => $media(carbon_get_post_meta($id, 'gallery') ?: []),
        'vimeo_embed' => get_vimeo_embed_url(carbon_get_post_meta($id, 'vimeo-link') ?: ''),
        'bts' => $bts,
        // Fallback auf die früheren Einzelfelder web-image-1..3, falls die Galerie noch leer ist
        'web_images' => $media(carbon_get_post_meta($id, 'web-gallery') ?: [
            carbon_get_post_meta($id, 'web-image-1'),
            carbon_get_post_meta($id, 'web-image-2'),
            carbon_get_post_meta($id, 'web-image-3'),
        ]),
        'link' => get_permalink($id),
        'project_categories' => $project_categories,
    ];
}

// -> Alle veröffentlichten Projekte, egal welche Kategorie (neueste zuerst)
function get_all_project_ids(): array {
    return array_map('intval', get_posts([
        'post_type' => 'project',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
        'fields' => 'ids',
    ]));
}

// -> Link für den «Alle Projekte»-Button: gewählte Seite, sonst die Seite /projekte
function get_all_projects_url(array $association = []): string {
    $page_id = (int) ($association[0]['id'] ?? 0);
    if ($page_id && get_post_status($page_id) === 'publish') {
        return get_permalink($page_id);
    }
    $page = get_page_by_path('projekte');
    return $page ? get_permalink($page) : '';
}

// -> Vimeo-Link (vimeo.com/123, vimeo.com/123/hash, player.vimeo.com/video/123?h=hash) in eine Embed-URL umwandeln
function get_vimeo_embed_url(string $url): string {
    if (!preg_match('~vimeo\.com/(?:.*?/)?(?:video/)?(\d+)(?:/([a-z0-9]+))?~i', $url, $match)) {
        return '';
    }
    $query = ['dnt' => 1];
    parse_str((string) parse_url($url, PHP_URL_QUERY), $params);
    $hash = $params['h'] ?? ($match[2] ?? '');
    if ($hash) $query = ['h' => $hash] + $query;
    return 'https://player.vimeo.com/video/' . $match[1] . '?' . http_build_query($query);
}

// -> Querverweis: ausgewählte Projekte, auf mindestens PROJECT_RELATED_MIN ergänzt mit den nächsten Projekten (nach Datum, am Ende wieder von vorne)
function get_related_project_ids(int $id): array {
    $related = [];
    foreach (carbon_get_post_meta($id, 'related-project') ?: [] as $item) {
        $related_id = (int) ($item['id'] ?? 0);
        if ($related_id && $related_id !== $id && get_post_status($related_id) === 'publish' && !in_array($related_id, $related, true)) {
            $related[] = $related_id;
        }
    }
    if (count($related) >= PROJECT_RELATED_MIN) {
        return array_slice($related, 0, PROJECT_RELATED_MAX);
    }

    $ids = array_map('intval', get_posts([
        'post_type' => 'project',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
        'fields' => 'ids',
    ]));
    $index = array_search($id, $ids, true);
    $start = $index === false ? 0 : $index + 1;
    $count = count($ids);
    for ($i = 0; $i < $count && count($related) < PROJECT_RELATED_MIN; $i++) {
        $candidate = $ids[($start + $i) % $count];
        if ($candidate !== $id && !in_array($candidate, $related, true)) {
            $related[] = $candidate;
        }
    }
    return $related;
}
