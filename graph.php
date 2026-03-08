<?php

require_once __DIR__ . '/vendor/autoload.php';

use Ve\Metaparser\{Chunker, Fs, Metaparser};
use Ve\Metaparser\Graph;

$directory = new Fs\Directory('/mnt/data');

$metadata = [];
foreach ($directory->getFiles('php') as $file) {
    if (strstr($file, '/vendor')) {
        continue;
    }
    $parser = new Metaparser($file);
    $metadata = [...$metadata, ...$parser->getMetadata()];
}

// Chunking
// 0. Prepare call graph
// 1. Sort graph by number of callers
// 2. Iterate graph, for every chunk:
// 	2a. include root node
// 	2b. include caller sources up to chunk size
// 	2c. if more callers are there, add new chunk and goto 2a

$graph = new Graph\Builder($metadata)
        ->sort()
        ->getGraph();

$chunker = new Chunker();
foreach ($graph as $node) {
    $chunker->setPrefix($node->root);

    foreach ($node->getCallers() as $caller) {
        $chunker->push($caller);
    }
    $chunker->flush();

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
