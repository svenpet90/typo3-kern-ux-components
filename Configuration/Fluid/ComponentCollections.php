<?php

declare(strict_types=1);

/*
 * Declarative component collection registration (TYPO3 v14.1+).
 *
 * The key is the fully qualified name of the ComponentCollection class on
 * purpose: TYPO3 v14 uses this configuration and ignores the class, TYPO3 v13
 * uses the class. Keeping both under one namespace means the XML namespace in
 * templates stays the same across versions.
 */
return [
    'SvenPet90\\KernUx\\Components\\ComponentCollection' => [
        'templatePaths' => [
            // Integrators may add their own paths under a higher key to override
            // single components; paths are processed in reverse key order.
            10 => 'EXT:kern_ux_components/Resources/Private/Components',
        ],
    ],
];
