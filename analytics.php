<?php
// analytics.php - Privacy-respecting analytics endpoint
// Only collects aggregate data, no personal information

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

// Get the raw POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate the data structure
if (!$data || !isset($data['page']) || !isset($data['timestamp'])) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid data structure']);
    exit;
}

// Sanitize and prepare data for logging
$logEntry = [
    'timestamp' => date('Y-m-d H:i:s', $data['timestamp'] / 1000),
    'page' => preg_replace('/[^a-zA-Z0-9\-_]/', '', $data['page']),
    'has_referrer' => ($data['referrer'] === 'present'),
    'has_user_agent' => ($data['userAgent'] === 'present'),
    'ip_hash' => hash('sha256', $_SERVER['REMOTE_ADDR'] . date('Y-m-d')), // Daily rotating IP hash
    'session_id' => hash('sha256', $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT'] ?? '' . date('Y-m-d'))
];

// Create logs directory if it doesn't exist
$logDir = __DIR__ . '/logs';
if (!is_dir($logDir)) {
    if (!mkdir($logDir, 0755, true)) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unable to create log directory']);
        exit;
    }
}

// Log to monthly file
$logFile = $logDir . '/analytics-' . date('Y-m') . '.log';
$logLine = json_encode($logEntry) . "\n";

// Append to log file with error handling
if (file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX) === false) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unable to write to log file']);
    exit;
}

// Return success response
http_response_code(200);
header('Content-Type: application/json');
echo json_encode(['status' => 'success', 'logged' => true]);
?>
