<?php
declare(strict_types=1);

// সার্ভার সেটিংস ও লিমিট (1 GB RAM / 1 Core এর জন্য নিরাপদ)
return [
    // আপনার তৈরি করা YouTube API Key
    'youtube_api_key' => 'AIzaSyBC_zEVzRSyydHjyudvTrFRTBJ4LWO8AEk',

    // আপলোড ও স্টোরেজ লিমিট
    'max_upload_mb'       => 25,       // সর্বোচ্চ ২৫ মেগাবাইট ফাইল আপলোড
    'file_expire_minutes' => 15,       // ১৫ মিনিট পর ক্যাশ ফাইল ডিলিট হবে
    'storage_dir'         => __DIR__ . '/storage',
];