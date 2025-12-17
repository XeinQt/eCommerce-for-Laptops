<?php

// Workaround for OneDrive is_writable() issue
$cacheDir = __DIR__ . '/cache';

// Ensure directory exists
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0755, true);
}

// Create all necessary files
$requiredFiles = [
    'packages.php' => "<?php return array (\n);\n",
    'services.php' => "<?php return array (\n);\n",
    'providers.php' => "<?php return array (\n);\n",
    '.gitignore' => "*\n!.gitignore\n"
];

foreach ($requiredFiles as $file => $content) {
    $filePath = $cacheDir . '/' . $file;
    if (!file_exists($filePath)) {
        @file_put_contents($filePath, $content);
    }
}

// Test write capability
$testFile = $cacheDir . '/.test-write';
if (@file_put_contents($testFile, 'test')) {
    @unlink($testFile);
    return true;
}

return false;

