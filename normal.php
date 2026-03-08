<?php

require_once __DIR__ . '/vendor/autoload.php';

use Ve\Metaparser\{Chunker, Fs, Metaparser};

$directory = new Fs\Directory('/mnt/data');

$metadata = [];
foreach ($directory->getFiles('php') as $file) {
    if (strstr($file, '/vendor')) {
        continue;
    }
    $parser = new Metaparser($file);
    $metadata = [...$metadata, ...$parser->getMetadata()];
}

$chunker = new Chunker();
foreach ($metadata as $data) {
    $chunker->push($data);
}
$chunker->flush();

$chunks = $chunker->getAll();

echo count($chunks) . " total chunks\n\n";

$total = 0;
for ($i = 0; $i < count($chunks); $i++) {
    echo strlen($chunks[$i]) . " in chunk {$i}\n";
    echo $chunks[$i];
    echo "\n# ------------------------------\n";
    echo "\n\n";
    $total += strlen($chunks[$i]);
}
echo "total {$total} chars (about " . $total / 4 . " tokens)\n";
