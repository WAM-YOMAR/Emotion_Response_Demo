<?php
// ===== ERROR HANDLING =====
error_reporting(0);
ini_set('display_errors', 0);
header("Content-Type: application/json");

// Handle POST requests (AJAX calls)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_set_cookie_params(['samesite' => 'Strict']);
    session_start();
    
    // Validate required data
    if (!isset($_POST['data']) || !isset($_POST['emotion_scenario'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required data']);
        exit;
    }
    
    // Extract base64 audio data
    $data = $_POST['data'];
    if (strpos($data, ',') !== false) {
        $data = substr($data, strpos($data, ",") + 1);
    }
    $decodedData = base64_decode($data, true);
    
    if ($decodedData === false) {
        echo json_encode(['success' => false, 'error' => 'Invalid audio data']);
        exit;
    }
    
    // Clean emotion scenario
    $emotion_scenario = trim($_POST['emotion_scenario']);
    $clean_scenario = preg_replace('/[^a-zA-Z0-9\s\-]/', '', $emotion_scenario);
    $clean_scenario = preg_replace('/\s+/', '_', $clean_scenario);
    $clean_scenario = trim($clean_scenario, '_');
    if (empty($clean_scenario)) $clean_scenario = 'unknown';
    
    // Ensure wav directory exists
    if (!file_exists('wav')) {
        if (!mkdir('wav', 0755, true)) {
            echo json_encode(['success' => false, 'error' => 'Cannot create wav directory']);
            exit;
        }
    }
    
    // Generate filename and save
    $id = session_id();
    if (empty($id)) {
        session_regenerate_id(true);
        $id = session_id();
    }
    
    $filename = "wav/{$id}_{$clean_scenario}_response.wav";
    
    if (file_put_contents($filename, $decodedData) === false) {
        echo json_encode(['success' => false, 'error' => 'Failed to save audio file']);
        exit;
    }
    
    // Optional: Run emotion analyzer if available
    $emotions = ['neutral' => '0', 'happy' => '0', 'sad' => '0', 'anger' => '0', 'fear' => '0'];
    $analyzer = "bin/OpenVokaWavMean-3-3-win64.exe";
    
    if (file_exists($analyzer)) {
        $output = shell_exec(escapeshellcmd($analyzer) . " " . escapeshellarg($filename) . " 2>&1");
        if ($output && strpos($output, ':') !== false) {
            $lines = explode("\n", substr($output, strpos($output, ':') + 2));
            $emotions = [
                'neutral' => trim($lines[0] ?? '0'),
                'happy' => trim($lines[1] ?? '0'),
                'sad' => trim($lines[2] ?? '0'),
                'anger' => trim($lines[3] ?? '0'),
                'fear' => trim($lines[4] ?? '0')
            ];
        }
    }
    
    // Save to session
    $_SESSION['status'] = '1';
    foreach ($emotions as $key => $value) {
        $_SESSION[$key] = $value;
    }
    
    echo json_encode(['success' => true, 'message' => 'Recording saved successfully']);
    exit;
}
// If not POST request, continue to serve HTML
?>