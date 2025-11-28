<?php

return [
    'optimizers' => [
        Spatie\ImageOptimizer\Optimizers\Jpegoptim::class => [
            '--max=85',
            '--strip-all',
            '--all-progressive',
        ],

        Spatie\ImageOptimizer\Optimizers\Pngquant::class => [
            '--force',
            '--quality=85-100',
        ],

        Spatie\ImageOptimizer\Optimizers\Optipng::class => [
            '-i0',
            '-o2',
            '-quiet',
        ],

        Spatie\ImageOptimizer\Optimizers\Svgo::class => [
            '--disable=cleanupIDs',
        ],

        Spatie\ImageOptimizer\Optimizers\Gifsicle::class => [
            '-b',
            '-O3',
        ],

        Spatie\ImageOptimizer\Optimizers\Cwebp::class => [
            '-m 6',
            '-pass 10',
            '-mt',
            '-q 85',
        ],
    ],

    'timeout' => 60,

    'log_optimizer_activity' => false,
];
