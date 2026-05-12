<?php
// Language handler

session_start();

// Set default language to Indonesian
if (!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'id';
}

// Switch language if requested
if (isset($_GET['lang']) && in_array($_GET['lang'], ['id', 'en'])) {
    $_SESSION['language'] = $_GET['lang'];
}

// Load language file
$lang_file = dirname(__FILE__) . '/lang/lang-' . $_SESSION['language'] . '.php';
if (file_exists($lang_file)) {
    include $lang_file;
} else {
    // Fallback to Indonesian if language file not found
    include dirname(__FILE__) . '/lang/lang-id.php';
}

// Get current language
function getCurrentLanguage() {
    return isset($_SESSION['language']) ? $_SESSION['language'] : 'id';
}

// Get translated string
function t($key) {
    global $lang;
    return isset($lang[$key]) ? $lang[$key] : $key;
}

// Get language name
function getLanguageName($code) {
    $names = [
        'id' => 'Indonesia',
        'en' => 'English'
    ];
    return isset($names[$code]) ? $names[$code] : $code;
}
?>
