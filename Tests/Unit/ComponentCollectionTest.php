<?php

declare(strict_types=1);

namespace SvenPet90\KernUx\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SvenPet90\KernUx\Components\ComponentCollection;
use TYPO3Fluid\Fluid\View\TemplateView;

/**
 * Guards the registration itself: the folder layout the collection expects, the
 * namespace parity between the TYPO3 v13 class and the v14 configuration, and
 * both documented ways of importing the namespace.
 */
final class ComponentCollectionTest extends TestCase
{
    private const ROOT = __DIR__.'/../..';

    public function testEveryComponentTemplateFollowsTheResolvableFolderLayout(): void
    {
        $templates = glob(self::ROOT.'/Resources/Private/Components/{*,*/*}/*.fluid.html', \GLOB_BRACE) ?: [];

        self::assertGreaterThan(50, \count($templates), 'Expected the full component set to be present');
        foreach ($templates as $template) {
            // A component only resolves when folder and file name match, e. g.
            // Components/Alert/Title/Title.fluid.html -> <kern:alert.title />.
            $folder = basename(\dirname($template));
            $name = basename($template, '.fluid.html');
            self::assertSame($folder, $name, $template.' must be named after its folder');
        }
    }

    public function testNoComponentTemplateUsesThePlainHtmlSuffix(): void
    {
        $stray = array_diff(
            glob(self::ROOT.'/Resources/Private/Components/{*,*/*}/*.html', \GLOB_BRACE) ?: [],
            glob(self::ROOT.'/Resources/Private/Components/{*,*/*}/*.fluid.html', \GLOB_BRACE) ?: [],
        );

        // TemplatePaths is pinned to the "fluid.html" format, so a plain .html
        // file would silently never resolve.
        self::assertSame([], array_values($stray));
    }

    public function testDeclarativeConfigurationUsesTheCollectionClassAsNamespace(): void
    {
        $config = require self::ROOT.'/Configuration/Fluid/ComponentCollections.php';

        // TYPO3 v14 reads this file, v13 reads the class. Both must live under
        // the same namespace, otherwise templates would need different xmlns
        // declarations per TYPO3 version.
        self::assertArrayHasKey(ComponentCollection::class, $config);
        self::assertNotEmpty($config[ComponentCollection::class]['templatePaths'] ?? []);
    }

    public function testGlobalNamespaceAliasPointsAtTheCollection(): void
    {
        $namespaces = require self::ROOT.'/Configuration/Fluid/Namespaces.php';

        self::assertSame(['kern' => [ComponentCollection::class]], $namespaces);
    }

    public function testComponentsResolveViaLocalXmlnsImport(): void
    {
        // The README offers this as the alternative to the global "kern" prefix.
        $view = new TemplateView();
        $view->getRenderingContext()->getTemplatePaths()->setTemplateSource(
            '<html xmlns:k="http://typo3.org/ns/SvenPet90/KernUx/Components/ComponentCollection"'
            .' data-namespace-typo3-fluid="true"><k:button>Klick</k:button></html>',
        );

        self::assertStringContainsString('class="kern-btn kern-btn--primary"', $view->render());
    }
}
