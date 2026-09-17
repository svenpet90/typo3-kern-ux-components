<?php

declare(strict_types=1);

namespace SvenPet90\KernUx\Tests\Functional;

use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Boots a real TYPO3 instance to cover what standalone Fluid cannot:
 *
 *  - that a third-party extension's Configuration/Fluid/*.php is read at all
 *    (it is picked up by PseudoServiceProvider, not by a class of ours),
 *  - that the EXT: path in ComponentCollections.php resolves,
 *  - that components resolve on TYPO3 v14 through the declarative collection,
 *    which ignores our ComponentCollection class entirely.
 */
final class ComponentRegistrationTest extends FunctionalTestCase
{
    /**
     * Only the container is needed here, so skip the schema setup — it would
     * dominate the runtime without covering anything.
     */
    protected bool $initializeDatabase = false;

    protected array $testExtensionsToLoad = [
        'svenpet90/typo3-kern-ux-components',
    ];

    /**
     * The fixture declares no xmlns, so this only passes when
     * Configuration/Fluid/Namespaces.php was picked up by the package manager.
     */
    public function testGlobalKernPrefixResolvesWithoutXmlnsImport(): void
    {
        $html = $this->render(__DIR__.'/Fixtures/Button.html');

        self::assertStringContainsString('class="kern-btn kern-btn--secondary kern-btn--large"', $html);
        self::assertStringContainsString('<span class="kern-label">Klick</span>', $html);
    }

    /**
     * Covers the nested component call (Email delegates to Input) plus the
     * accessibility wiring, under the registration TYPO3 actually uses.
     */
    public function testNestedComponentResolvesAndKeepsAccessibilityWiring(): void
    {
        $html = $this->render(__DIR__.'/Fixtures/Form.html');

        self::assertStringContainsString('type="email"', $html);
        self::assertStringContainsString('aria-describedby="n-hint n-error"', $html);
        self::assertStringContainsString('aria-invalid="true"', $html);
        self::assertStringContainsString('<div class="kern-hint" id="n-hint">', $html);
    }

    private function render(string $template): string
    {
        return $this->get(ViewFactoryInterface::class)
            ->create(new ViewFactoryData(templatePathAndFilename: $template))
            ->render();
    }
}
