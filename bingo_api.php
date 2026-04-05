<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

function json_response(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function sanitize_room_id(string $roomId): string
{
    $roomId = preg_replace('/[^A-Za-z0-9_-]/', '', $roomId);
    return is_string($roomId) ? $roomId : '';
}

function sanitize_host_key(string $hostKey): string
{
    $hostKey = preg_replace('/[^A-Za-z0-9]/', '', $hostKey);
    return is_string($hostKey) ? $hostKey : '';
}

function room_storage_path(string $roomId): string
{
    return __DIR__ . DIRECTORY_SEPARATOR . 'bingo_rooms' . DIRECTORY_SEPARATOR . $roomId . '.json';
}

function default_room_state(): array
{
    return [
        'version' => 0,
        'hostKey' => '',
        'lionFreeMode' => true,
        'drawnNumbers' => [],
        'currentBall' => null,
        'statusText' => 'Pulsa SORTEAR para comenzar',
        'updatedAt' => gmdate(DATE_ATOM),
    ];
}

function public_room_state(array $state): array
{
    $public = $state;
    unset($public['hostKey']);
    return $public;
}

function require_host_access(array &$state, string $requestHostKey): void
{
    if (($state['hostKey'] ?? '') === '' && $requestHostKey !== '') {
        $state['hostKey'] = $requestHostKey;
        return;
    }

    if (($state['hostKey'] ?? '') === '' || $requestHostKey === '' || !hash_equals((string)$state['hostKey'], $requestHostKey)) {
        json_response(['ok' => false, 'error' => 'forbidden'], 403);
    }
}

function ensure_storage_dir(string $path): void
{
    if (!is_dir($path) && !mkdir($path, 0777, true) && !is_dir($path)) {
        json_response(['ok' => false, 'error' => 'No se pudo crear el almacenamiento de la sala.'], 500);
    }
}

function read_state_from_handle($handle): array
{
    rewind($handle);
    $raw = stream_get_contents($handle);
    if (!is_string($raw) || trim($raw) === '') {
        return default_room_state();
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return default_room_state();
    }

    return array_replace(default_room_state(), $decoded);
}

function write_state_to_handle($handle, array $state): void
{
    $state['updatedAt'] = gmdate(DATE_ATOM);
    rewind($handle);
    ftruncate($handle, 0);
    fwrite($handle, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    fflush($handle);
}

function build_pool(array $state): array
{
    $drawn = array_flip(array_map('strval', $state['drawnNumbers'] ?? []));
    $pool = [];

    for ($number = 1; $number <= 75; $number++) {
        if (!isset($drawn[(string) $number])) {
            $pool[] = $number;
        }
    }

    if (!isset($drawn['LION'])) {
        $pool[] = 'LION';
    }

    return $pool;
}

function format_draw_value($value): array
{
    if ($value === 'LION') {
        return [
            'type' => 'LION',
            'label' => '🦁 Leoncito',
            'status' => 'Salió: LEONCITO',
            'ballLetter' => '🦁',
            'ballNumber' => '!',
        ];
    }

    $num = (int) $value;
    $letters = ['B', 'I', 'N', 'G', 'O'];
    $col = intdiv(max($num - 1, 0), 15);
    $letter = $letters[$col] ?? 'B';

    return [
        'type' => 'number',
        'label' => $letter . '-' . $num,
        'status' => 'Salió: ' . $letter . '-' . $num,
        'ballLetter' => $letter,
        'ballNumber' => (string) $num,
    ];
}

$roomId = sanitize_room_id((string)($_GET['room'] ?? $_POST['room'] ?? ''));
if ($roomId === '') {
    json_response(['ok' => false, 'error' => 'missing_room'], 400);
}

$storageDir = __DIR__ . DIRECTORY_SEPARATOR . 'bingo_rooms';
ensure_storage_dir($storageDir);
$statePath = room_storage_path($roomId);
$action = strtolower((string)($_GET['action'] ?? $_POST['action'] ?? 'state'));
$requestHostKey = sanitize_host_key((string)($_GET['host'] ?? $_POST['host'] ?? ''));

$handle = fopen($statePath, 'c+');
if ($handle === false) {
    json_response(['ok' => false, 'error' => 'No se pudo abrir la sala.'], 500);
}

if (!flock($handle, LOCK_EX)) {
    fclose($handle);
    json_response(['ok' => false, 'error' => 'No se pudo bloquear la sala.'], 500);
}

$state = read_state_from_handle($handle);

switch ($action) {
    case 'state':
        flock($handle, LOCK_UN);
        fclose($handle);
        json_response(['ok' => true, 'state' => public_room_state($state)]);
        break;

    case 'draw':
        require_host_access($state, $requestHostKey);
        $pool = build_pool($state);
        if ($pool === []) {
            $state['statusText'] = '¡Se acabaron los números!';
            $state['currentBall'] = [
                'type' => 'finished',
                'ballLetter' => '—',
                'ballNumber' => '?',
            ];
            $state['version'] = (int) ($state['version'] ?? 0) + 1;
            write_state_to_handle($handle, $state);
            flock($handle, LOCK_UN);
            fclose($handle);
            json_response(['ok' => true, 'state' => public_room_state($state), 'finished' => true]);
        }

        $picked = $pool[random_int(0, count($pool) - 1)];
        $state['drawnNumbers'] = array_values(array_merge($state['drawnNumbers'] ?? [], [$picked]));
        $drawData = format_draw_value($picked);
        $state['currentBall'] = [
            'type' => $drawData['type'],
            'value' => $picked,
            'ballLetter' => $drawData['ballLetter'],
            'ballNumber' => $drawData['ballNumber'],
        ];
        $state['statusText'] = $drawData['status'];
        $state['version'] = (int) ($state['version'] ?? 0) + 1;
        write_state_to_handle($handle, $state);
        flock($handle, LOCK_UN);
        fclose($handle);
        json_response(['ok' => true, 'state' => public_room_state($state), 'drawnValue' => $picked]);
        break;

    case 'reset':
        require_host_access($state, $requestHostKey);
        $lionFreeMode = filter_var($_POST['lionFreeMode'] ?? $_GET['lionFreeMode'] ?? true, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($lionFreeMode === null) {
            $lionFreeMode = true;
        }

        $state = default_room_state();
        $state['hostKey'] = $requestHostKey;
        $state['lionFreeMode'] = $lionFreeMode;
        $state['version'] = (int) ($state['version'] ?? 0) + 1;
        write_state_to_handle($handle, $state);
        flock($handle, LOCK_UN);
        fclose($handle);
        json_response(['ok' => true, 'state' => public_room_state($state)]);
        break;

    case 'set_mode':
        require_host_access($state, $requestHostKey);
        $lionFreeMode = filter_var($_POST['lionFreeMode'] ?? $_GET['lionFreeMode'] ?? true, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($lionFreeMode === null) {
            $lionFreeMode = true;
        }

        $state['lionFreeMode'] = $lionFreeMode;
        $state['drawnNumbers'] = [];
        $state['currentBall'] = null;
        $state['statusText'] = 'Pulsa SORTEAR para comenzar';
        $state['version'] = (int) ($state['version'] ?? 0) + 1;
        write_state_to_handle($handle, $state);
        flock($handle, LOCK_UN);
        fclose($handle);
        json_response(['ok' => true, 'state' => public_room_state($state)]);
        break;

    default:
        flock($handle, LOCK_UN);
        fclose($handle);
        json_response(['ok' => false, 'error' => 'Acción no válida.'], 400);
}
