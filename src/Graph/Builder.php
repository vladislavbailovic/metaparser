<?php

namespace Ve\Metaparser\Graph;

use Ve\Metaparser\Metadata;

class Builder
{
    /** @var Node[] */
    private array $nodes = [];

    /**
     * @param Metadata[] $metadata
     */
    public function __construct(array $metadata)
    {
        foreach ($metadata as $datapoint) {
            $node = new Node($datapoint);

            $call = $node->getCall();
            $pattern = $node->getCallPattern();

            foreach ($metadata as $caller) {
                if ($datapoint->name === $caller->name) {
                    continue;
                }
                $code = $caller->getSource();
                if (
                    stristr($code, $call) !== false &&
                    (bool)preg_match($pattern, $code)
                ) {
                    $node->addCaller($caller);
                }
            }
            $this->nodes[] = $node;
        }
    }

    public function sort(): Builder
    {
        usort($this->nodes, function (Node $a, Node $b): int {
            if ($a->getCount() === $b->getCount()) {
                return 0;
            }
            return $a->getCount() > $b->getCount() ? -1 : 1;
        });
        return $this;
    }

    /** @return Node[] */
    public function getGraph(): array
    {
        return $this->nodes;
    }

}
