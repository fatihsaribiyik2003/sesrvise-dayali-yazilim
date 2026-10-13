<?php

$urls = [
    "https://cdn.shopier.app/pictures_mid/ikutoys_84c6618d25329aa2d32b678126d4bb40.JPG",
    "https://cdn.shopier.app/pictures_mid/ikutoys_42bfa085c6cf53a2e44679a5e71c49bf.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_d2fcf348381314f6d47b6a7fca71d5d1.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_74323d159b33fee87ea10924e387358c.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_bf00b27a5a379230e9a8dded4b7f4205.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_bfcbc760b2380b2bded30a0f69df9f26.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_8a26c0336d30de66bbe90a091d6e09e5.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_f48c741ee3242f15bac72b8c66a53637.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_4e4bda2338e18c7d89e262dda90e7025.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_837b41c92bf234ff7cd455489a6d7390.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_27d77c9d0eaaac16f76eb4451ba7dfb7.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_956b0be11bc3f6ca3dffda018863a182.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_3884e379c25b6c00028695c9a63efff3.jpg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_3c918c41aace2dc4e69c4bcfa7612b99.jpeg",
    "https://cdn.shopier.app/pictures_mid/ikutoys_d2b5edd50daf83d1870f0a2563620c5d.jpeg"
];

$dir = __DIR__ . '/public/images/shopier';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

foreach ($urls as $index => $url) {
    $id = $index + 1;
    $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
    $filename = $dir . "/product_{$id}.{$ext}";
    
    echo "Downloading {$url} to {$filename}...\n";
    $content = file_get_contents($url);
    if ($content) {
        file_put_contents($filename, $content);
        echo "Saved product_{$id}.{$ext}\n";
    } else {
        echo "Failed to download $url\n";
    }
}
