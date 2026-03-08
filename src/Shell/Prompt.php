<?php

namespace Ve\Metaparser\Shell;

class Prompt
{
    private bool $isDone = false;

    public function __construct(
        private string $prompt,
    ) {
    }

    public function isDone(): bool
    {
        return $this->isDone;
    }

    public function getUserInput(): string
    {
        flush();
        printf($this->prompt);
        $in = fgets(STDIN);
        if ($in === false) {
            $this->isDone = true;
            return '';
        }
        return trim($in);
    }
}
