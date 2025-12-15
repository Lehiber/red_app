<?php

require __DIR__ . '/vendor/autoload.php';

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

try {
    echo "Testing Image Manager Instantiation...\n";
    $manager = new ImageManager(new Driver());
    echo "Manager created successfully.\n";

    $path = storage_path('app/public/test_image.jpg');
    // Create a dummy image
    $img = imagecreate(100, 100);
    imagecolorallocate($img, 255, 0, 0);
    imagejpeg($img, $path);
    echo "Test image created at $path\n";

    echo "Reading image...\n";
    $image = $manager->read($path);
    echo "Image read successfully.\n";

    if ($image->width() > 200 || $image->height() > 200) {
        $image->scaleDown(width: 200, height: 200);
    }

    $outputDir = storage_path('app/public/images');
    if (!file_exists($outputDir)) {
        mkdir($outputDir, 0755, true);
    }

    $outputPath = $outputDir . '/test_output.jpg';
    echo "Saving to $outputPath...\n";
    $image->toJpeg(50)->save($outputPath);
    echo "Image saved successfully.\n";

} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
