<?php
// Define files that should not be modified
$protected_files = ['index.php', 'config.php', '.htaccess'];

foreach ($protected_files as $file) {
    $file_path = __DIR__ . '/' . $file;

    if (file_exists($file_path)) {
        chmod($file_path, 0444); // Make files read-only
    }
}

// Block file uploads if not from an admin user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES)) {
    die('File uploads are not allowed!');
}

// Block file modifications using PUT/DELETE
if ($_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    die('Unauthorized request!');
}
?>
