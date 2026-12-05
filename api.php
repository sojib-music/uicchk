<?php
// টাইমআউট এবং মেমোরি লিমিট মুক্ত করা
set_time_limit(0);
ini_set('memory_limit', '512M');

$RENDER_BASE = 'https://fvz.onrender.com';
$action = isset($_GET['action']) ? trim($_GET['action']) : '';

// ১. ভিডিও লিঙ্ক সাবমিট
if ($action === 'add') {
    header('Content-Type: application/json; charset=utf-8');
    $input = json_decode(file_get_contents('php://input'), true);
    $videoUrl = isset($input['url']) ? trim($input['url']) : '';

    if (empty($videoUrl) || !filter_var($videoUrl, FILTER_VALIDATE_URL)) {
        http_response_code(400);
        echo json_encode(['error' => 'ভ্যালিড ভিডিও লিঙ্ক দিন!']);
        exit;
    }

    $ch = curl_init($RENDER_BASE . '/api/add');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['url' => $videoUrl]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $res = curl_exec($ch);
    curl_close($ch);

    echo $res;
    exit;
}

// ২. টাস্ক স্ট্যাটাস চেক
if ($action === 'status') {
    header('Content-Type: application/json; charset=utf-8');
    $taskId = isset($_GET['task_id']) ? trim($_GET['task_id']) : '';

    $ch = curl_init($RENDER_BASE . '/api/status/' . urlencode($taskId));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $res = curl_exec($ch);
    curl_close($ch);

    echo $res ? $res : json_encode(['status' => 'failed']);
    exit;
}

// ৩. রিয়েল অডিও/ভিডিও বাইনারি স্ট্রিম প্রক্সি (কখনোই .html হবে না)
if ($action === 'proxy') {
    $targetUrl = isset($_GET['url']) ? $_GET['url'] : '';
    $fileName = isset($_GET['name']) ? $_GET['name'] : 'audio.mp3';

    if (empty($targetUrl)) {
        die('No URL provided');
    }

    // এক্সটেনশন ফিল্টার করা (.html বা .mp4.html জোরপূর্বক বাতিল)
    $fileName = preg_replace('/\.html$/i', '', $fileName);
    $fileName = preg_replace('/\.mp4\.html$/i', '.mp3', $fileName);
    
    // ফাইলের নাম ক্লিন করা
    $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $fileName);

    // হেডার সেট করা যাতে মোবাইল শতভাগ নিশ্চিত মিউজিক বা ভিডিও হিসেবে নেয়
    header('Content-Description: File Transfer');
    if (stripos($safeName, '.mp3') !== false || stripos($safeName, '.m4a') !== false) {
        header('Content-Type: audio/mpeg');
    } else {
        header('Content-Type: video/mp4');
    }
    header('Content-Disposition: attachment; filename="' . $safeName . '"');
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');

    if (ob_get_level()) {
        ob_end_clean();
    }

    // চ্যাঙ্ক বাই চ্যাঙ্ক সরাসরি স্ট্রিম করা
    $ch = curl_init($targetUrl);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36');
    curl_exec($ch);
    curl_close($ch);
    exit;
}