<?php

namespace Iambateman\Speedrun;

class Speedrun
{
    public function directory(?string $slug = null): string
    {
        $directory = rtrim((string) config('speedrun.directory'), DIRECTORY_SEPARATOR.'/');
        $path = $slug === null || $slug === ''
            ? $directory
            : $directory.DIRECTORY_SEPARATOR.ltrim($slug, DIRECTORY_SEPARATOR.'/');

        if ($this->isAbsolutePath($directory)) {
            return $path;
        }

        return base_path($path);
    }

    private function isAbsolutePath(string $path): bool
    {
        return str_starts_with($path, '/')
            || (bool) preg_match('#^[A-Za-z]:[\\\\/]#', $path)
            || str_starts_with($path, '\\\\');
    }
}
