<?php

namespace Ve\Metaparser;

use PhpParser\Node;
use PhpParser\NodeVisitorAbstract;

class Collector extends NodeVisitorAbstract
{
    private string|null $currentClass = null;

    /**
     * @var MetadataItem[]
     */
    private $data = [];

    public function enterNode(Node $node)
    {
        // Collect standalone functions
        if ($node instanceof Node\Stmt\Function_) {
            $this->data[] = new MetadataItem(
                $node->name->toString(),
                $node->getStartFilePos(),
                $node->getEndFilePos(),
            );
        }

        // Collect class methods
        if (
            $node instanceof Node\Stmt\Class_ ||
            $node instanceof Node\Stmt\Trait_
        ) {
            $this->currentClass = $node->name !== null
                ? $node->name->toString() : 'anonymous';
        }

        if ($node instanceof Node\Stmt\ClassMethod && $this->currentClass !== null) {
            $className = $this->currentClass ?? 'anonymous';
            $this->data[] = new MetadataItem(
                "{$className}::{$node->name->toString()}",
                $node->getStartFilePos(),
                $node->getEndFilePos(),
            );
        }
        return null;
    }

    public function leaveNode(Node $node)
    {
        if ($node instanceof Node\Stmt\Class_) {
            $this->currentClass = null;
        }
        return null;
    }

    /**
     * @return Metadata[]
     */
    public function getMetadata(string $filePath): array
    {
        return array_map(function (MetadataItem $item) use ($filePath): Metadata {
            return $item->intoMetadata($filePath);
        }, $this->data);
    }
}

class MetadataItem
{
    public function __construct(
        public readonly string $name,
        public readonly int $start,
        public readonly int $end,
    ) {
    }

    public function intoMetadata(string $filePath): Metadata
    {
        return new Metadata(
            $filePath,
            $this->name,
            $this->start,
            $this->end,
        );
    }
}
