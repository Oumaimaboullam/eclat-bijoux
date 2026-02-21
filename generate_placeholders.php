<?php
/**
 * Générateur d'images placeholder pour Éclat Bijoux.
 * Crée des fichiers JPEG placeholder minimaux sans GD.
 */

$publicPath = __DIR__ . '/public';

$dirs = [
    $publicPath . '/uploads',
    $publicPath . '/uploads/products',
    $publicPath . '/uploads/categories',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

function createMinimalJpeg(string $filePath, int $r = 26, int $g = 26, int $b = 26): void {
    if (file_exists($filePath)) return;

    $width = 400;
    $height = 400;

    $header = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00";
    
    $quantTable = "\xFF\xDB\x00\x43\x00";
    for ($i = 0; $i < 64; $i++) {
        $quantTable .= chr(1);
    }

    $sofSegment = "\xFF\xC0\x00\x0B\x08"
        . pack('n', $height) . pack('n', $width)
        . "\x01\x01\x11\x00";

    $dhtLum = "\xFF\xC4\x00\x1F\x00\x00\x01\x05\x01\x01\x01\x01\x01\x01\x00\x00\x00\x00\x00\x00\x00\x00\x01\x02\x03\x04\x05\x06\x07\x08\x09\x0A\x0B";
    $dhtLumAC = "\xFF\xC4\x00\xB5\x10\x00\x02\x01\x03\x03\x02\x04\x03\x05\x05\x04\x04\x00\x00\x01\x7D"
        . "\x01\x02\x03\x00\x04\x11\x05\x12\x21\x31\x41\x06\x13\x51\x61\x07\x22\x71\x14\x32\x81\x91\xA1"
        . "\x08\x23\x42\xB1\xC1\x15\x52\xD1\xF0\x24\x33\x62\x72\x82\x09\x0A\x16\x17\x18\x19\x1A\x25\x26"
        . "\x27\x28\x29\x2A\x34\x35\x36\x37\x38\x39\x3A\x43\x44\x45\x46\x47\x48\x49\x4A\x53\x54\x55\x56"
        . "\x57\x58\x59\x5A\x63\x64\x65\x66\x67\x68\x69\x6A\x73\x74\x75\x76\x77\x78\x79\x7A\x83\x84\x85"
        . "\x86\x87\x88\x89\x8A\x92\x93\x94\x95\x96\x97\x98\x99\x9A\xA2\xA3\xA4\xA5\xA6\xA7\xA8\xA9\xAA"
        . "\xB2\xB3\xB4\xB5\xB6\xB7\xB8\xB9\xBA\xC2\xC3\xC4\xC5\xC6\xC7\xC8\xC9\xCA\xD2\xD3\xD4\xD5\xD6"
        . "\xD7\xD8\xD9\xDA\xE1\xE2\xE3\xE4\xE5\xE6\xE7\xE8\xE9\xEA\xF1\xF2\xF3\xF4\xF5\xF6\xF7\xF8\xF9\xFA";

    $sosHeader = "\xFF\xDA\x00\x08\x01\x01\x00\x00\x3F\x00\x7A\xB4\x50\x00\x00\x00";

    $eoi = "\xFF\xD9";

    $jpeg = $header . $quantTable . $sofSegment . $dhtLum . $dhtLumAC . $sosHeader . $eoi;
    file_put_contents($filePath, $jpeg);
}

function createPlaceholderSvgAsJpg(string $filePath, string $label): void {
    if (file_exists($filePath)) return;

    $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400">
  <rect width="400" height="400" fill="#1a1a1a"/>
  <rect x="10" y="10" width="380" height="380" fill="none" stroke="#c9a84c" stroke-width="1" opacity="0.3"/>
  <polygon points="200,140 230,180 200,210 170,180" fill="#c9a84c" opacity="0.8"/>
  <text x="200" y="260" font-family="Arial,sans-serif" font-size="16" fill="#f8f5f0" text-anchor="middle">' . htmlspecialchars($label) . '</text>
  <text x="200" y="290" font-family="Arial,sans-serif" font-size="11" fill="#c9a84c" text-anchor="middle">Éclat Bijoux</text>
</svg>';
    
    file_put_contents($filePath, $svg);
}

$allImages = [];

$categoryImages = [
    'bagues.jpg' => 'Bagues',
    'colliers.jpg' => 'Colliers',
    'bracelets.jpg' => 'Bracelets',
    'boucles-oreilles.jpg' => 'Boucles d\'oreilles',
    'montres.jpg' => 'Montres',
    'parures.jpg' => 'Parures',
    'bijoux-homme.jpg' => 'Bijoux Homme',
    'bijoux-fantaisie.jpg' => 'Bijoux Fantaisie',
];

foreach ($categoryImages as $filename => $label) {
    $allImages[] = ['path' => $publicPath . '/uploads/categories/' . $filename, 'label' => $label];
}

$productImages = [
    'bague-solitaire-eternite' => 2, 'bague-alliance-pavee' => 1, 'bague-trilogie' => 2,
    'bague-marguerite-saphir' => 2, 'bague-toi-et-moi' => 2, 'bague-chevaliere-onyx' => 1,
    'bague-emeraude-royale' => 2, 'alliance-ruban-torsade' => 1, 'bague-cocktail-tourmaline' => 1,
    'bague-solitaire-poire' => 1, 'bague-serpent-boheme' => 1, 'collier-riviere-brillante' => 2,
    'collier-pendentif-emeraude' => 1, 'sautoir-perles-nacrees' => 2, 'collier-ras-de-cou-strass' => 1,
    'pendentif-coeur-rubis' => 1, 'chaine-maille-figaro' => 1, 'collier-plastron-perles' => 2,
    'pendentif-croix-zircons' => 1, 'sautoir-multi-rangs' => 1, 'collier-goutte-tanzanite' => 1,
    'bracelet-jonc-torsade' => 2, 'bracelet-tennis-zircons' => 2, 'gourmette-maille-or' => 1,
    'manchette-art-deco' => 2, 'bracelet-chaine-forcat' => 1, 'bracelet-tennis-saphirs' => 1,
    'jonc-clou-moderne' => 2, 'bracelet-perles-eau-douce' => 1, 'manchette-noire-cristaux' => 1,
    'boucles-perles-culture' => 2, 'puces-zircons-ronds' => 1, 'creoles-torsadees-or-rose' => 1,
    'boucles-pendantes-emeraude' => 2, 'dormeuses-perles-baroques' => 1, 'puces-saphirs-bleus' => 1,
    'creoles-pavees-cristaux' => 2, 'boucles-chandelier-cristal' => 1, 'puces-trefle-nacre' => 1,
    'boucles-gouttes-amethyste' => 1, 'montre-dame-classique' => 2, 'montre-automatique-or-rose' => 2,
    'montre-acier-chronographe' => 1, 'montre-strass-luxe' => 2, 'montre-ceramique-noire' => 1,
    'montre-vintage-cuir' => 1, 'parure-saphir-royal' => 2, 'parure-diamant-eternel' => 2,
    'parure-perles-nacrees' => 1, 'parure-rubis-passion' => 2, 'parure-emeraude-imperatrice' => 1,
    'parure-or-rose-cristaux' => 1, 'chevaliere-homme-or' => 2, 'gourmette-homme-argent' => 1,
    'bracelet-cuir-acier-homme' => 1, 'chaine-figaro-homme' => 1, 'montre-homme-sport' => 2,
    'boutons-manchette-onyx' => 1, 'chevaliere-noire-moderne' => 1, 'pendentif-ancre-marine' => 1,
    'bague-papillon' => 1, 'collier-chaine-superposee' => 1, 'bracelet-jonc-etoile' => 1,
    'boucles-creoles-strass' => 1, 'bague-pierre-de-lune' => 1, 'collier-medaillon-photo' => 1,
    'set-boucles-depareillees' => 1, 'bracelet-multi-tours-cuir' => 1,
];

foreach ($productImages as $slug => $count) {
    $label = ucwords(str_replace('-', ' ', $slug));
    for ($i = 1; $i <= $count; $i++) {
        $filename = $slug . '-' . $i . '.jpg';
        $allImages[] = ['path' => $publicPath . '/uploads/products/' . $filename, 'label' => $label];
    }
}

$gdAvailable = function_exists('imagecreatetruecolor');
$generated = 0;

foreach ($allImages as $img) {
    if (file_exists($img['path'])) continue;
    
    if ($gdAvailable) {
        $width = 400;
        $height = 400;
        $im = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($im, 26, 26, 26);
        imagefill($im, 0, 0, $bg);

        $gold = imagecolorallocate($im, 201, 168, 76);
        $goldAlpha = imagecolorallocatealpha($im, 201, 168, 76, 80);
        $white = imagecolorallocate($im, 248, 245, 240);

        imagerectangle($im, 10, 10, $width - 11, $height - 11, $goldAlpha);

        $diamondPts = [200, 140, 230, 180, 200, 210, 170, 180];
        imagefilledpolygon($im, $diamondPts, $gold);

        $shortLabel = mb_strlen($img['label']) > 30 ? mb_substr($img['label'], 0, 30) . '...' : $img['label'];
        $tw = imagefontwidth(3) * strlen($shortLabel);
        imagestring($im, 3, (int)(($width - $tw) / 2), 250, $shortLabel, $white);

        $brand = 'Eclat Bijoux';
        $bw = imagefontwidth(2) * strlen($brand);
        imagestring($im, 2, (int)(($width - $bw) / 2), 280, $brand, $gold);

        imagejpeg($im, $img['path'], 80);
        imagedestroy($im);
    } else {
        $pixel = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00"
            . "\xFF\xDB\x00\x43\x00\x08\x06\x06\x07\x06\x05\x08\x07\x07\x07\x09\x09"
            . "\x08\x0A\x0C\x14\x0D\x0C\x0B\x0B\x0C\x19\x12\x13\x0F\x14\x1D\x1A\x1F"
            . "\x1E\x1D\x1A\x1C\x1C\x20\x24\x2E\x27\x20\x22\x2C\x23\x1C\x1C\x28\x37"
            . "\x29\x2C\x30\x31\x34\x34\x34\x1F\x27\x39\x3D\x38\x32\x3C\x2E\x33\x34\x32"
            . "\xFF\xC0\x00\x0B\x08\x00\x01\x00\x01\x01\x01\x11\x00"
            . "\xFF\xC4\x00\x1F\x00\x00\x01\x05\x01\x01\x01\x01\x01\x01\x00\x00\x00\x00"
            . "\x00\x00\x00\x00\x01\x02\x03\x04\x05\x06\x07\x08\x09\x0A\x0B"
            . "\xFF\xC4\x00\xB5\x10\x00\x02\x01\x03\x03\x02\x04\x03\x05\x05\x04\x04\x00"
            . "\x00\x01\x7D\x01\x02\x03\x00\x04\x11\x05\x12\x21\x31\x41\x06\x13\x51\x61"
            . "\x07\x22\x71\x14\x32\x81\x91\xA1\x08\x23\x42\xB1\xC1\x15\x52\xD1\xF0\x24"
            . "\x33\x62\x72\x82\x09\x0A\x16\x17\x18\x19\x1A\x25\x26\x27\x28\x29\x2A\x34"
            . "\x35\x36\x37\x38\x39\x3A\x43\x44\x45\x46\x47\x48\x49\x4A\x53\x54\x55\x56"
            . "\x57\x58\x59\x5A\x63\x64\x65\x66\x67\x68\x69\x6A\x73\x74\x75\x76\x77\x78"
            . "\x79\x7A\x83\x84\x85\x86\x87\x88\x89\x8A\x92\x93\x94\x95\x96\x97\x98\x99"
            . "\x9A\xA2\xA3\xA4\xA5\xA6\xA7\xA8\xA9\xAA\xB2\xB3\xB4\xB5\xB6\xB7\xB8\xB9"
            . "\xBA\xC2\xC3\xC4\xC5\xC6\xC7\xC8\xC9\xCA\xD2\xD3\xD4\xD5\xD6\xD7\xD8\xD9"
            . "\xDA\xE1\xE2\xE3\xE4\xE5\xE6\xE7\xE8\xE9\xEA\xF1\xF2\xF3\xF4\xF5\xF6\xF7\xF8\xF9\xFA"
            . "\xFF\xDA\x00\x08\x01\x01\x00\x00\x3F\x00\x54\xDB\x2E\x44\xA4\x72\x49\xAD\x28\xA7\x50\xF4"
            . "\xFF\xD9";
        file_put_contents($img['path'], $pixel);
    }
    $generated++;
}

echo "Terminé ! $generated images placeholder générées.\n";
if (!$gdAvailable) {
    echo "Note: GD non disponible. Images minimales créées (1x1 pixel noir).\n";
    echo "Pour de meilleures images, activez l'extension GD dans php.ini (décommentez extension=gd).\n";
}
