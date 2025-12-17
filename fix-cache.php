<?php

// Workaround for OneDrive path issue with is_writable()
$cacheDir = __DIR__ . '/bootstrap/cache';

// Create directory if it doesn't exist
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0755, true);
}

// Create necessary cache files
$files = ['packages.php', 'services.php', 'providers.php'];
foreach ($files as $file) {
    $filePath = $cacheDir . '/' . $file;
    if (!file_exists($filePath)) {
        file_put_contents($filePath, "<?php return array (\n);\n");
    }
}

// Create .gitignore
$gitignore = $cacheDir . '/.gitignore';
if (!file_exists($gitignore)) {
    file_put_contents($gitignore, "*\n!.gitignore\n");
}

echo "Cache directory fixed!\n";

