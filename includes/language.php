<?php
/**
 * Language Handler (Hindi / English)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle language switch request
if (isset($_GET['lang']) && in_array($_GET['lang'], ['hi', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('site_lang', $_GET['lang'], time() + (86400 * 30), '/');
    
    // Redirect back without lang query param
    $redirect = strtok($_SERVER['REQUEST_URI'], '?');
    header("Location: " . $redirect);
    exit;
}

// Determine current language
if (isset($_SESSION['lang'])) {
    $current_lang = $_SESSION['lang'];
} elseif (isset($_COOKIE['site_lang'])) {
    $current_lang = $_COOKIE['site_lang'];
    $_SESSION['lang'] = $current_lang;
} else {
    $current_lang = 'hi'; // Default Hindi
    $_SESSION['lang'] = 'hi';
}

// Translations dictionary
$translations = [
    'hi' => [
        'home' => 'होम',
        'bjp' => 'भाजपा',
        'congress' => 'कांग्रेस',
        'other' => 'अन्य',
        'support' => 'सहायता',
        'admin_login' => 'एडमिन लॉगिन',
        'hero_title' => 'अपनी फोटो के साथ राजनीतिक कार्ड बनाएं!',
        'hero_subtitle' => 'BJP, Congress और अन्य पार्टियों के शानदार डिज़ाइन में अपना कस्टम कार्ड तैयार करें और डाउनलोड करें।',
        'get_started' => 'अब शुरू करें',
        'select_category' => 'कार्ड की श्रेणी चुनें',
        'view_all' => 'सभी देखें',
        'popular_designs' => 'लोकप्रिय कार्ड डिज़ाइन',
        'view_all_designs' => 'सभी डिज़ाइन देखें',
        'secure_payment' => '100% Secure Payment',
        'instant_download' => 'Instant Download After Payment',
        'support_247' => '24x7 Support हमेशा आपके साथ',
        'need_help' => 'Need Help? WhatsApp पर संपर्क करें',
        'name_label' => 'पूरा नाम (Full Name)',
        'mobile_label' => 'मोबाइल नंबर (Mobile Number)',
        'photo_label' => 'अपनी फोटो अपलोड करें (Upload Photo)',
        'submit_details' => 'विवरण जमा करें और आगे बढ़ें',
        'order_summary' => 'ऑर्डर सारांश और भुगतान',
        'card_price' => 'कार्ड मूल्य',
        'pay_with_razorpay' => 'Razorpay से भुगतान करें',
        'download_card' => 'एचडी पीएनजी डाउनलोड करें',
        'track_order' => 'ऑर्डर ट्रैक करें',
        'privacy_policy' => 'गोपनीयता नीति',
        'terms' => 'नियम व शर्तें',
        'disclaimer' => 'यह एक स्वतंत्र तृतीय-पक्ष प्लेटफ़ॉर्म है। यह किसी भी राजनीतिक दल की आधिकारिक वेबसाइट या सरकार का दस्तावेज़ नहीं है।'
    ],
    'en' => [
        'home' => 'Home',
        'bjp' => 'BJP',
        'congress' => 'Congress',
        'other' => 'Other',
        'support' => 'Support',
        'admin_login' => 'Admin Login',
        'hero_title' => 'Create Political Cards with Your Photo!',
        'hero_subtitle' => 'Design and download personalized custom cards in BJP, Congress, and other party themes.',
        'get_started' => 'Get Started',
        'select_category' => 'Select Card Category',
        'view_all' => 'View All',
        'popular_designs' => 'Popular Card Designs',
        'view_all_designs' => 'View All Designs',
        'secure_payment' => '100% Secure Payment',
        'instant_download' => 'Instant Download After Payment',
        'support_247' => '24x7 Support Always With You',
        'need_help' => 'Need Help? Contact on WhatsApp',
        'name_label' => 'Full Name',
        'mobile_label' => 'Mobile Number',
        'photo_label' => 'Upload Your Photograph',
        'submit_details' => 'Submit Details & Proceed',
        'order_summary' => 'Order Summary & Payment',
        'card_price' => 'Card Price',
        'pay_with_razorpay' => 'Pay with Razorpay',
        'download_card' => 'Download HD PNG',
        'track_order' => 'Track Order',
        'privacy_policy' => 'Privacy Policy',
        'terms' => 'Terms & Conditions',
        'disclaimer' => 'This is an independent third-party platform. It is not an official website of any political party or government identity document.'
    ]
];

function __($key) {
    global $current_lang, $translations;
    return $translations[$current_lang][$key] ?? $key;
}
?>
