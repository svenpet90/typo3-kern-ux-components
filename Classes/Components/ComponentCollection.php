<?php

declare(strict_types=1);

namespace SvenPet90\KernUx\Components;

use TYPO3Fluid\Fluid\Core\Component\AbstractComponentCollection;
use TYPO3Fluid\Fluid\View\TemplatePaths;

/**
 * Registers the KERN-UX components as a Fluid component collection.
 *
 * TYPO3 v14 registers collections declaratively via
 * Configuration/Fluid/ComponentCollections.php and ignores this class. TYPO3 v13
 * has no such configuration file, so the class is what makes the components
 * resolvable there. Both registrations deliberately use the same namespace
 * (this class name), so templates are identical on v13 and v14.
 */
final class ComponentCollection extends AbstractComponentCollection
{
    public function getTemplatePaths(): TemplatePaths
    {
        $templatePaths = new TemplatePaths();

        // Fluid 5 (TYPO3 v14) probes "<Name>.fluid.html" before "<Name>.html" on
        // its own, but the Fluid 4.x shipped with TYPO3 v13 only ever appends the
        // configured format. Declaring the format explicitly is what makes the
        // .fluid.html naming convention resolve on both versions.
        $templatePaths->setFormat('fluid.html');

        // Resolved relative to this file so the collection works in Composer mode,
        // in classic mode and in standalone Fluid (tests) alike.
        $templatePaths->setTemplateRootPaths([
            \dirname(__DIR__, 2).'/Resources/Private/Components/',
        ]);

        return $templatePaths;
    }
}
