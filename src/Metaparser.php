<?php

namespace Ve\Metaparser;

use PhpParser\Lexer;
use PhpParser\NodeTraverser;
use PhpParser\Parser\Php8;
use PhpParser\ParserAbstract;

class Metaparser
{
    public function __construct(
        private string $path,
    ) {
    }

    private function getParser(): ParserAbstract
    {
        return new Php8(new Lexer());
    }

    /**
     * @return Metadata[]
     */
    public function getMetadata(): array
    {
        $code = file_get_contents($this->path);
        if ($code === false) {
            return [];
        }

        $parser = $this->getParser();
        $ast = $parser->parse($code);
        if ($ast === null) {
            return [];
        }

        $traverser = new NodeTraverser();
        $collector = new Collector();
        $traverser->addVisitor($collector);
        $traverser->traverse($ast);

        return $collector->getMetadata($this->path);
    }
}
