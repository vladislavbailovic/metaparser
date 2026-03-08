<?php

namespace Ve\Metaparser\Fs;

class Directory
{
    public function __construct(
        private string $root,
    ) {
    }

    /**
     * @return string[]
     */
    public function getFiles(string $extension): array
    {
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->root)
        );

        foreach ($iterator as $file) {
            if (!$file instanceof \SplFileInfo) {
                continue;
            }
            if ($file->isFile() && $file->getExtension() === $extension) {
                $files[] = $file->getPathname();
            }
        }
        return $files;
    }
}
