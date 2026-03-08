<?php
require_once __DIR__ . '/vendor/autoload.php';

use Ve\Metaparser\Metadata;

$schema = new Metadata(
	"string",
	"string",
	0,
	0,
);
echo json_encode($schema);
echo "\n";
