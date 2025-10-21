<?php
session_start();

// 🔒 Prevent multiple access
if (isset($_SESSION['session_locked'])) {
    die("⚠️ This resource is already being accessed from another device/browser");
}
$_SESSION['session_locked'] = true;
$_SESSION['lock_time'] = time();

// Auto-unlock when script ends
register_shutdown_function(function() {
    unset($_SESSION['session_locked']);
});

// === CONFIGURATION ===
$url = 'http://159.89.207.207:3303/plaza_cafe/cron/print_label_images/38uXblVQaVyfhibijPBEgdWiIVEx7oYcJUiaYD6HTCms5kBJePtpWzBA7bHJWrHe';
$printerName = 'labelp'; // USB printer name
$electronAppPath = 'C:\\AppServ\\www\\electron-printer\\';

// ✅ Validate URL
if (!filter_var($url, FILTER_VALIDATE_URL)) {
    die("❌ Invalid URL format");
}

// 🧾 Fetch label content to extract item ID
$html = @file_get_contents($url);
if ($html === false || empty($html)) {
    die("❌ Failed to fetch label content from URL");
}

$plain_text = strip_tags($html);
$plain_text_array = explode(' ', $plain_text);
$item_id = $plain_text_array[0] ?? '';

// ✅ Escape parameters safely
$escapedUrl = escapeshellarg($url);
$escapedPrinter = escapeshellarg($printerName);

// 🖨️ Run Electron silently to print
$command = "cd $electronAppPath && npm start $escapedUrl $escapedPrinter";
var_dump($command); exit();
$output = shell_exec($command);

// ✅ After printing, send print status
if ($output) {
    $statusUrl = "http://159.89.207.207:3303/plaza_cafe/cron/print_label_status/38uXblVQaVyfhibijPBEgdWiIVEx7oYcJUiaYD6HTCms5kBJePtpWzBA7bHJWrHe/$item_id";
    @file_get_contents($statusUrl);

    echo "✅ Label printed successfully and status updated.";
} else {
    echo "⚠️ Failed to execute print command.";
}
?>
