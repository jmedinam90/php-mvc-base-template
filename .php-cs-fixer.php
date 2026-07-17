<?php

$finder = PhpCsFixer\Finder::create()
    ->in([
        __DIR__ . '/src/controllers',
        __DIR__ . '/src/services/app',
        __DIR__ . '/src/helpers'
    ])
    ->name('*.php');

return (new PhpCsFixer\Config())
    ->setRules([
        'indentation_type' => true,
        'line_ending' => true,
        'no_trailing_whitespace' => true,
        'array_syntax' => ['syntax' => 'short'],
        'single_quote' => true,
        'binary_operator_spaces' => [
            'default' => 'single_space'
        ],
        'no_unused_imports' => true
    ])
    ->setFinder($finder);
