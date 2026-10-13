<?php

$url = 'https://www.shopier.com/ikutoys';
$html = file_get_contents($url);

if (!$html) {
    die("Failed to fetch URL\n");
}

$dom = new DOMDocument();
@$dom->loadHTML($html);

$xpath = new DOMXPath($dom);
$products = $xpath->query('//div[contains(@class, "product-item")]');

if ($products->length == 0) {
    // maybe try different selector
    echo "No product items found with class 'product-item'. Trying 'img'\n";
    $images = $xpath->query('//img');
    foreach ($images as $img) {
        $src = $img->getAttribute('src');
        if (strpos($src, 'product_image') !== false || strpos($src, 'shopier') !== false) {
             echo $src . "\n";
        }
    }
} else {
    foreach ($products as $product) {
        $img = $xpath->query('.//img', $product)->item(0);
        $title = $xpath->query('.//h4', $product)->item(0);
        if ($img && $title) {
            echo trim($title->nodeValue) . " -> " . $img->getAttribute('src') . "\n";
        }
    }
}
