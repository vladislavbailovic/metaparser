<?php

namespace Ve\Metaparser;

class Metadata
{
    private ?string $source = null;

    public function __construct(
        public readonly string $path,
        public readonly string $name,
        public readonly int $start,
        public readonly int $end,
    ) {
    }

    public function getSource(): string
    {
        if ($this->source !== null) {
            return $this->source;
        }

        $fp = fopen($this->path, 'rb');
        if (false === $fp) {
            return '';
        }

        fseek($fp, $this->start);

        $length = $this->end + 1 - $this->start;
        if ($length <= 0) {
            return '';
        }
        $data = fread($fp, $length);
        fclose($fp);

        $this->source = (string)$data;
        return $this->source;
    }
}
