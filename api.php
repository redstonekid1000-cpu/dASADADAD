<?php
// ==== EDIT THIS ====
// Shared secret between this site and your Python bot. Doesn't need to be
// fancy since this isn't for public/secure use, just pick any string.
define('API_SECRET', 'change-me');
// ====================

define('DATA_FILE', __DIR__ . '/messages.json');

header('Content-Type: application/json');

function load_messages() {
    if (!file_exists(DATA_FILE)) return [];
    $fh = fopen(DATA_FILE, 'r');
    flock($fh, LOCK_SH);
    $content = stream_get_contents($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

function save_messages($messages) {
    $fh = fopen(DATA_FILE, 'c');
    flock($fh, LOCK_EX);
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode($messages));
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
}

function bad($msg, $code = 400) {
    http_response_code($code);
    echo json_encode(['error' => $msg]);
    exit;
}

$action = $_REQUEST['action'] ?? '';

switch ($action) {

    // ---- used by the web page to show the chat log ----
    case 'fetch': {
        $after = (int)($_GET['after'] ?? 0);
        $messages = load_messages();
        $result = array_values(array_filter($messages, fn($m) => $m['id'] > $after));
        echo json_encode($result);
        break;
    }

    // ---- used by the web page's send box ----
    case 'send': {
        $username = trim(substr($_POST['username'] ?? 'Guest', 0, 32));
        $message  = trim(substr($_POST['message'] ?? '', 0, 500));
        if ($username === '') $username = 'Guest';
        if ($message === '') bad('Empty message');

        $messages = load_messages();
        $newId = empty($messages) ? 1 : max(array_column($messages, 'id')) + 1;
        $messages[] = [
            'id' => $newId,
            'username' => $username,
            'message' => $message,
            'source' => 'web',
            'relayed' => false,
            'created_at' => date('c'),
        ];
        save_messages($messages);
        echo json_encode(['ok' => true, 'id' => $newId]);
        break;
    }

    // ---- bot: pull web messages not yet posted to Discord ----
    case 'fetch_unrelayed': {
        if (($_GET['secret'] ?? '') !== API_SECRET) bad('Forbidden', 403);
        $messages = load_messages();
        $result = array_values(array_filter($messages, fn($m) => $m['source'] === 'web' && !$m['relayed']));
        echo json_encode($result);
        break;
    }

    // ---- bot: mark web messages as posted to Discord ----
    case 'mark_relayed': {
        if (($_POST['secret'] ?? '') !== API_SECRET) bad('Forbidden', 403);
        $ids = json_decode($_POST['ids'] ?? '[]', true);
        if (!is_array($ids) || empty($ids)) bad('No ids');
        $messages = load_messages();
        foreach ($messages as &$m) {
            if (in_array($m['id'], $ids)) $m['relayed'] = true;
        }
        unset($m);
        save_messages($messages);
        echo json_encode(['ok' => true]);
        break;
    }

    // ---- bot: post a Discord message into the shared log ----
    case 'post_from_discord': {
        if (($_POST['secret'] ?? '') !== API_SECRET) bad('Forbidden', 403);
        $username = trim(substr($_POST['username'] ?? 'Discord', 0, 32));
        $message  = trim(substr($_POST['message'] ?? '', 0, 500));
        if ($message === '') bad('Empty message');

        $messages = load_messages();
        $newId = empty($messages) ? 1 : max(array_column($messages, 'id')) + 1;
        $messages[] = [
            'id' => $newId,
            'username' => $username,
            'message' => $message,
            'source' => 'discord',
            'relayed' => true,
            'created_at' => date('c'),
        ];
        save_messages($messages);
        echo json_encode(['ok' => true]);
        break;
    }

    default:
        bad('Unknown action');
}
