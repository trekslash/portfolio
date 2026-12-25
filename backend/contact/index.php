<?php
/**
 * Kontaktformular: verschickt die Nachricht per wp_mail() und
 * findet die Seite mit dem Formular (für den Bialetti-Link im Header).
 *
 * Ablauf: Formular (frontend/views/modules/contact.php) → wp-admin/admin-post.php
 * → handle_contact_form() → zurück zur Seite mit ?kontakt=gesendet#kontakt
 */

// -> An diese Adresse geht die Nachricht, wenn im Backend nichts eingetragen ist
const CONTACT_DEFAULT_RECIPIENT = 'nathalie@nathalietschanz.ch';

// -> Name der Aktion, die das Formular an admin-post.php schickt
const CONTACT_ACTION = 'portfolio_contact';

// -> Für Besucher (nicht eingeloggt) und für eingeloggte Personen
add_action('admin_post_nopriv_' . CONTACT_ACTION, 'handle_contact_form');
add_action('admin_post_' . CONTACT_ACTION, 'handle_contact_form');

function handle_contact_form(): void
{
    $page_id = (int) ($_POST['page_id'] ?? 0);
    $back = $page_id ? get_permalink($page_id) : home_url('/');

    // -> Sicherheitscheck (Nonce): kommt die Anfrage wirklich von unserem Formular?
    if (!wp_verify_nonce($_POST['contact_nonce'] ?? '', CONTACT_ACTION)) {
        contact_redirect($back, 'fehler');
    }

    // -> Honeypot: Dieses Feld ist für Menschen unsichtbar. Ist es ausgefüllt, war es ein Bot.
    //    Wir tun so, als hätte alles geklappt, verschicken aber nichts.
    if (!empty($_POST['website'])) {
        contact_redirect($back, 'gesendet');
    }

    // -> Eingaben bereinigen
    $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

    // -> Pflichtfelder prüfen
    if ($name === '' || !is_email($email) || $message === '') {
        contact_redirect($back, 'unvollstaendig');
    }

    $subject = 'Kontaktformular: Nachricht von ' . $name;
    $body = "Name: {$name}\nE-Mail: {$email}\n\nNachricht:\n{$message}\n";
    // -> «Antworten» im Mailprogramm geht direkt an die Person, die geschrieben hat
    $headers = ['Reply-To: ' . $name . ' <' . $email . '>'];

    $sent = wp_mail(get_contact_recipient($page_id), $subject, $body, $headers);
    contact_redirect($back, $sent ? 'gesendet' : 'fehler');
}

// -> Zurück zur Seite, mit Status in der Adresse und direkt beim Formular (#kontakt)
function contact_redirect(string $url, string $status): void
{
    wp_safe_redirect(add_query_arg('kontakt', $status, $url) . '#kontakt');
    exit;
}

// -> Empfänger aus dem Modul auf der Seite lesen (nie aus dem Formular, sonst könnte jemand Spam an beliebige Adressen schicken)
function get_contact_recipient(int $page_id): string
{
    foreach (carbon_get_post_meta($page_id, 'modules') ?: [] as $module) {
        if ($module['_type'] === 'contact' && is_email($module['recipient'] ?? '')) {
            return $module['recipient'];
        }
    }
    return CONTACT_DEFAULT_RECIPIENT;
}

// -> Status nach dem Absenden (aus ?kontakt=...), für die Meldung im Formular
function get_contact_status(): string
{
    $status = sanitize_key($_GET['kontakt'] ?? '');
    return in_array($status, ['gesendet', 'fehler', 'unvollstaendig'], true) ? $status : '';
}

// -> Link zum Kontaktformular: erste Seite mit dem Modul «Kontaktformular», sonst /ueber-mich/
function get_contact_url(): string
{
    static $url = null;
    if ($url !== null) {
        return $url;
    }

    foreach (get_pages(['post_status' => 'publish']) as $page) {
        $types = array_column(carbon_get_post_meta($page->ID, 'modules') ?: [], '_type');
        if (in_array('contact', $types, true)) {
            return $url = get_permalink($page) . '#kontakt';
        }
    }
    return $url = home_url('/ueber-mich/#kontakt');
}
