<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$count = 0;

foreach (['src', 'tests', 'examples', 'scripts'] as $directory) {
    $path = $root . DIRECTORY_SEPARATOR . $directory;
    if (!is_dir($path)) {
        continue;
    }
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if (!$file instanceof SplFileInfo || !$file->isFile() || $file->getExtension() !== 'php') {
            continue;
        }
        $source = file_get_contents($file->getPathname());
        if ($source === false || str_starts_with($source, "\xEF\xBB\xBF")) {
            fwrite(STDERR, 'Invalid or BOM-prefixed PHP file: ' . $file->getPathname() . PHP_EOL);
            exit(1);
        }
        try {
            if (token_get_all($source, TOKEN_PARSE) === []) {
                fwrite(STDERR, 'Empty PHP source: ' . $file->getPathname() . PHP_EOL);
                exit(1);
            }
        } catch (ParseError $error) {
            fwrite(STDERR, $file->getPathname() . ': ' . $error->getMessage() . PHP_EOL);
            exit(1);
        }
        if (!str_ends_with($source, "\n")) {
            fwrite(STDERR, 'Missing final newline: ' . $file->getPathname() . PHP_EOL);
            exit(1);
        }
        $count++;
    }
}

fwrite(STDOUT, sprintf("PHP lint valid: %d files\n", $count));
