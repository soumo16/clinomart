<?php
include_once '../../config/config.php';

header('Content-Type: application/json');

$field = strtolower(trim($_GET['field'] ?? ''));
$term = trim($_GET['term'] ?? '');
$termLower = strtolower($term);

$allowed = ['services', 'specialist', 'category'];
if (!in_array($field, $allowed, true)) {
    echo json_encode([]);
    exit;
}

$sql = "
    SELECT $field AS val FROM doctors WHERE status = 'approved'
    UNION ALL
    SELECT $field AS val FROM clinics WHERE status = 'approved'
";

$res = mysqli_query($conn, $sql);
if (!$res) {
    echo json_encode([]);
    exit;
}

$tokens = [];
while ($row = mysqli_fetch_assoc($res)) {
    $raw = trim((string)($row['val'] ?? ''));
    if ($raw === '') {
        continue;
    }

    foreach (explode(',', $raw) as $part) {
        $token = trim($part);
        if ($token === '') {
            continue;
        }

        $key = strtolower($token);
        if ($termLower !== '' && strpos($key, $termLower) === false) {
            continue;
        }

        if (!isset($tokens[$key])) {
            $tokens[$key] = $token;
        }
    }
}

natcasesort($tokens);
$tokens = array_values($tokens);

if (count($tokens) > 20) {
    $tokens = array_slice($tokens, 0, 20);
}

echo json_encode(array_map(function ($v) {
    return ['label' => $v, 'value' => $v];
}, $tokens));
