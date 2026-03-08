<?php

namespace Ve\Metaparser;

class Chunker
{
    private string $prefix = '';

    /** @var string[] */
    private array $chunks = [];
    private string $current = '';

    public function __construct(
        private int $max = 9000,
    ) {
    }

    public function setPrefix(Metadata $data): void
    {
        $this->prefix = $this->intoChunk($data);
    }

    public function push(Metadata $data): void
    {
        $content = $this->intoChunk($data);
        if (strlen($this->prefix) + strlen($this->current) + strlen($content) > $this->max) {
            $this->flush();
        }
        $this->current .= $content;
    }

    public function flush(): void
    {
        if ($this->current !== '') {
            $this->chunks[] = $this->prefix . $this->current;
            $this->current = '';
        }
    }

    private function intoChunk(Metadata $data): string
    {
        $source = $data->getSource();
        return <<<EOCHUNK
            /*
            AUDIT_CONTEXT
            file: {$data->path}
            name: {$data->name}
            */
            {$source}

            EOCHUNK;
    }

    /**
     * @return string[]
     */
    public function getAll(): array
    {
        return $this->chunks;
    }
}
