<?php

function isIsolatedScratchPath(string $path, string $scratch): bool
{
    $normalize = static fn (string $value): string => rtrim(strtolower(str_replace('\\', '/', $value)), '/');
    $base = realpath($scratch);
    $parts = explode('/', str_replace('\\', '/', $path));
    if ($base === false || ! str_ends_with($normalize($base), '/hermes/cache/scratch')
        || in_array('..', $parts, true) || in_array('.', $parts, true)
        || ! str_starts_with($normalize($path).'/', $normalize($scratch).'/')) {
        return false;
    }

    $ancestor = $path;
    while (! file_exists($ancestor) && ! is_link($ancestor)) {
        $parent = dirname($ancestor);
        if ($parent === $ancestor) {
            return false;
        }
        $ancestor = $parent;
    }
    $resolved = realpath($ancestor);

    return $resolved !== false && str_starts_with($normalize($resolved).'/', $normalize($base).'/');
}
