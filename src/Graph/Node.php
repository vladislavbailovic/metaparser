<?php

namespace Ve\Metaparser\Graph;

use Ve\Metaparser\Metadata;

class Node
{
    /** @var Metadata[] */
    private array $callers = [];

    public function __construct(
        public readonly Metadata $root
    ) {
    }

    public function addCaller(Metadata $item): void
    {
        $this->callers[] = $item;
    }

    /** @return Metadata[] */
    public function getCallers(): array
    {
        return $this->callers;
    }

    public function getCount(): int
    {
        return count($this->callers);
    }

    public function getCall(): string
    {
        return preg_replace(
            '/([_a-z0-9]+::)?([_a-z0-9])/i',
            '$2',
            $this->root->name
        ) . '(';
    }

    public function getCallPattern(): string
    {
        $isStatic = strstr($this->root->name, '::') !== false;
        $startRx  = $isStatic
            ? '(::|->)'
            : '(^|\s)';
        return '/' .
            '(?<!funct' . 'ion\s)' .
            $startRx .
            preg_quote($this->getCall(), '/') .
            '/i';
    }
}
