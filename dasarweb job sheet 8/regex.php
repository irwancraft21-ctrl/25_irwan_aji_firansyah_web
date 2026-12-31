<?php
// 5.1 - Huruf kecil
$pattern = '/[a-z]/';
$text = 'This is a Sample Text.';
echo preg_match($pattern, $text) ? "Huruf kecil ditemukan!" : "Tidak ada huruf kecil!";
echo "<br>";

// 5.2 - Satu atau lebih digit
$pattern = '/[0-9]+/';
$text = 'There are 123 apples.';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}
echo "<br>";

// 5.3 - Penggantian teks
$pattern = '/apple/';
$replacement = 'banana';
$text = 'I like apple pie.';
$new_text = preg_replace($pattern, $replacement, $text);
echo $new_text . "<br>";

// 5.4 - Kuantifier * (0 atau lebih)
$pattern = '/go*d/';
$text = 'god is good.';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}
echo "<br>";

// 5.5 - Kuantifier ? (0 atau 1)
$pattern = '/go?d/';
$text = 'god is good.';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}
echo "<br>";

// 5.6 - Kuantifier {n,m}
$pattern = '/go{1,2}d/';
$text = 'god is good, goood is long.';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}