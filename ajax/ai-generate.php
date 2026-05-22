<?php
header('Content-Type: application/json');

require_once dirname(__DIR__) . '/config/env.php';
require_once dirname(__DIR__) . '/includes/auth.php';

if (!isAdminLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please log in.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$title = trim($input['title'] ?? '');
$city = trim($input['city'] ?? '');
$type = trim($input['property_type'] ?? '');

if ($title === '' || $city === '' || $type === '') {
    echo json_encode(['success' => false, 'message' => 'Title, city, and property type are required.']);
    exit;
}

$apiKey = env('GEMINI_API_KEY');
if ($apiKey === '' || $apiKey === 'your_gemini_api_key_here') {
    echo json_encode(['success' => false, 'message' => 'Gemini API key not configured. Add GEMINI_API_KEY to your .env file.']);
    exit;
}

$prompt = sprintf(
    "Write a professional, engaging real estate property description (120-180 words) for:\n" .
    "Title: %s\nProperty Type: %s\nCity: %s\n\n" .
    "Highlight location benefits, lifestyle appeal, and investment value. Use warm, premium tone. " .
    "Return ONLY the description text, no headings or bullet points.",
    $title,
    $type,
    $city
);

$payload = [
    'contents' => [
        ['parts' => [['text' => $prompt]]],
    ],
    'generationConfig' => [
        'temperature' => 0.8,
        'maxOutputTokens' => 512,
    ],
];

$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent?key=' . urlencode($apiKey);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_TIMEOUT        => 30,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($curlError) {
    echo json_encode(['success' => false, 'message' => 'API connection error: ' . $curlError]);
    exit;
}

$data = json_decode($response, true);

if ($httpCode !== 200) {
    $errMsg = $data['error']['message'] ?? 'AI API returned an error.';
    echo json_encode(['success' => false, 'message' => $errMsg]);
    exit;
}

$text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

if ($text === '') {
    echo json_encode(['success' => false, 'message' => 'No description generated. Try again.']);
    exit;
}

echo json_encode([
    'success'     => true,
    'description' => trim($text),
]);
