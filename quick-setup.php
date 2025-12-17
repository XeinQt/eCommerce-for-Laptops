<?php

/**
 * Quick Setup Script - Fixes OneDrive path issues and sets up Laravel
 */

echo "=== Laravel Quick Setup ===\n\n";

// 1. Fix cache directory
echo "1. Setting up cache directory...\n";
$cacheDir = __DIR__ . '/bootstrap/cache';
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0755, true);
}

$cacheFiles = [
    'packages.php' => "<?php return array (\n);\n",
    'services.php' => "<?php return array (\n);\n",
    'providers.php' => "<?php return array (\n);\n",
    '.gitignore' => "*\n!.gitignore\n"
];

foreach ($cacheFiles as $file => $content) {
    $filePath = $cacheDir . '/' . $file;
    if (!file_exists($filePath)) {
        @file_put_contents($filePath, $content);
    }
}
echo "   ✓ Cache directory ready\n";

// 2. Check/Set APP_KEY
echo "2. Checking APP_KEY...\n";
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $envContent = file_get_contents($envFile);
    if (strpos($envContent, 'APP_KEY=') === false || strpos($envContent, 'APP_KEY=base64:') === false) {
        $newKey = 'base64:' . base64_encode(random_bytes(32));
        file_put_contents($envFile, "\nAPP_KEY=$newKey\n", FILE_APPEND);
        echo "   ✓ APP_KEY generated\n";
    } else {
        echo "   ✓ APP_KEY already exists\n";
    }
} else {
    echo "   ⚠ .env file not found. Please create it first.\n";
}

// 3. Run migrations
echo "3. Running migrations...\n";
exec('php artisan migrate --force 2>&1', $output, $return);
if ($return === 0) {
    echo "   ✓ Migrations completed\n";
} else {
    echo "   ⚠ Migration may have issues. Check output:\n";
    echo "   " . implode("\n   ", $output) . "\n";
}

// 4. Seed database
echo "4. Seeding database...\n";
exec('php artisan db:seed 2>&1', $output, $return);
if ($return === 0) {
    echo "   ✓ Database seeded\n";
} else {
    echo "   ⚠ Seeding may have issues. Check output:\n";
    echo "   " . implode("\n   ", $output) . "\n";
}

// 5. Create storage link
echo "5. Creating storage link...\n";
exec('php artisan storage:link 2>&1', $output, $return);
if ($return === 0) {
    echo "   ✓ Storage link created\n";
} else {
    echo "   ⚠ Storage link may already exist\n";
}

echo "\n=== Setup Complete! ===\n";
echo "You can now run:\n";
echo "  npm run dev\n";
echo "  php artisan serve\n";
echo "\n";

