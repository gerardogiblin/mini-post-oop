<?php

spl_autoload_register(function ($class) {

    $prefixes = [
        'App\\Config\\' => __DIR__ . '/config/',
        'App\\' => __DIR__ . '/src/'
    ];

    foreach ($prefixes as $prefix => $baseDir) {

        $prefixLength = strlen($prefix);

        if (strncmp($prefix, $class, $prefixLength) !== 0) {
            continue;
        }

        $relativeClass = substr($class, $prefixLength);

        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require_once $file;
        }

        return;
    }

});
