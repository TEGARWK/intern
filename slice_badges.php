<?php

$sourcePath = '/home/gusriyandi/.gemini/antigravity/brain/c3cc6417-1f5b-4d9d-aaba-d6d8fd34cd16/rank_badges_1770578470190.png';
$outputDir = '/www/wwwroot/intern.aplikasidagang.co.id/public/assets/images/ranks/';

if (!file_exists($outputDir)) {
    mkdir($outputDir, 0755, true);
}

$source = imagecreatefromjpeg($sourcePath);
if (!$source) {
    die("Failed to load source image");
}

$width = imagesx($source);
$height = imagesy($source);

// Grid is 3 columns x 2 rows
$cols = 3;
$rows = 2;
$cellWidth = $width / $cols;
$cellHeight = $height / $rows;

$ranks = [
    ['S', 'A', 'B'],
    ['C', 'D', 'E']
];

foreach ($ranks as $row => $colRanks) {
    foreach ($colRanks as $col => $rank) {
        $crop = imagecrop($source, [
            'x' => $col * $cellWidth,
            'y' => $row * $cellHeight,
            'width' => $cellWidth,
            'height' => $cellHeight
        ]);

        if ($crop !== false) {
            $filename = strtolower($rank) . '.webp'; // Saving as WebP
            imagewebp($crop, $outputDir . $filename, 90);
            imagedestroy($crop);
            echo "Sliced Rank $rank to $outputDir$filename\n";
        }
    }
}

imagedestroy($source);
echo "Slicing complete.\n";
