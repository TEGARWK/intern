<?php

$sourcePath = '/home/gusriyandi/.gemini/antigravity/brain/c3cc6417-1f5b-4d9d-aaba-d6d8fd34cd16/mission_card_frame_v2_1770600681291.png';
$outputDir = '/www/wwwroot/intern.aplikasidagang.co.id/public/assets/images/ranks/';
$outputFile = $outputDir . 'frame.webp'; // Overwriting the previous frame.webp

if (!file_exists($outputDir)) {
    mkdir($outputDir, 0755, true);
}

// Create image from JPEG (Source is JPEG despite extension)
$image = imagecreatefromjpeg($sourcePath);

if (!$image) {
    die("Error: Failed to load source image.\n");
}

// Enable alpha blending and save alpha for transparent backgrounds
imagepalettetotruecolor($image);
imagealphablending($image, true);
imagesavealpha($image, true);

// Save as WebP
if (imagewebp($image, $outputFile, 100)) { // 100% quality for best frame details
    echo "Success: Frame converted and saved to $outputFile\n";
} else {
    echo "Error: Failed to save WebP image.\n";
}

imagedestroy($image);
?>
