<?php

require_once __DIR__ . '/vendor/autoload.php';



use Ve\Metaparser\{Fs, Metaparser, Shell};

$directory = new Fs\Directory('/mnt/data');
$prompt = new Shell\Prompt('> ');

$files = $directory->getFiles('php');
while (!$prompt->isDone()) {
    $in = $prompt->getUserInput();
    [$cmd, $rest] = explode(' ', "{$in }", 2);
    switch ($cmd) {
        case '!list': {
            print_r($files);
        } break;
        case '!show': {
            $idx = (int)($rest);
            if ($idx > 0 && $idx < count($files)) {
                print_r($files[$idx]);
                echo "\n";
            }
        } break;
        case '!parse': {
            $idx = (int)($rest);
            if ($idx > 0 && $idx < count($files)) {
                $parser = new Metaparser($files[$idx]);
                print_r(json_encode($parser->getMetadata()));
                echo "\n";
            }
        } break;
        default: {
            echo "{$in}\n";
        } break;
    }
}
