<?php

// Recreate empty runtime directories after a fresh checkout. Existing files are untouched.
$root = dirname(__DIR__);
foreach (['cache', 'logs', 'session', 'uploads', 'debugbar'] as $directory) {
    $path = $root . '/writable/' . $directory;
    if (!is_dir($path) && !mkdir($path, 0775, true) && !is_dir($path)) {
        throw new RuntimeException('Unable to create runtime directory: ' . $path);
    }
}
