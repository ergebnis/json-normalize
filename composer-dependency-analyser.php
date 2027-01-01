<?php

declare(strict_types=1);

/**
 * Copyright (c) 2021-2027 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/json-normalize
 */

use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // The packages are not used yet.
    ->ignoreErrorsOnPackages(
        [
            'ergebnis/json',
            'ergebnis/json-normalizer',
            'ergebnis/json-printer',
            'symfony/console',
        ],
        [
            ComposerDependencyAnalyser\Config\ErrorType::UNUSED_DEPENDENCY,
        ],
    );
