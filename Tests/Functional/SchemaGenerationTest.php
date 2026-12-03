<?php

declare(strict_types=1);

namespace SvenPet90\KernUx\Tests\Functional;

use Symfony\Component\Console\Tester\CommandTester;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Fluid\Command\SchemaCommand;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Covers the IDE autocompletion the README promises: fluid:schema:generate has to
 * emit an XSD for our namespace, listing every component.
 *
 * This also exercises getAvailableComponents(), which walks the folder layout —
 * a component in a wrongly named folder would be missing from the schema.
 */
final class SchemaGenerationTest extends FunctionalTestCase
{
    protected bool $initializeDatabase = false;

    protected array $testExtensionsToLoad = [
        'svenpet90/typo3-kern-ux-components',
    ];

    public function testSchemaContainsEveryComponentIncludingNestedOnes(): void
    {
        if ((new Typo3Version())->getMajorVersion() < 14) {
            // Schema generation for components arrived with TYPO3 v14 / Fluid 5;
            // the Fluid 4.x in v13 only emits ViewHelper schemas.
            self::markTestSkipped('Component schemas require TYPO3 v14');
        }

        $tester = new CommandTester($this->get(SchemaCommand::class));
        $tester->execute([]);

        self::assertSame(0, $tester->getStatusCode(), $tester->getDisplay());

        $schema = $this->schemaForOurNamespace();

        // A flat component, a nested one and a form wrapper.
        self::assertStringContainsString('name="button"', $schema);
        self::assertStringContainsString('name="alert.title"', $schema);
        self::assertStringContainsString('name="table.cell"', $schema);
        self::assertStringContainsString('name="email"', $schema);

        // Argument definitions are what makes autocompletion useful.
        self::assertStringContainsString('name="variant"', $schema);
    }

    private function schemaForOurNamespace(): string
    {
        // TYPO3 14.3.12 moved the output from var/transient/ into the
        // var/transient/fluid-schema/ subdirectory; both are accepted here
        // because the extension supports the whole ^14.0 range.
        $files = array_merge(
            glob(Environment::getVarPath().'/transient/fluid-schema/*.xsd') ?: [],
            glob(Environment::getVarPath().'/transient/*.xsd') ?: [],
        );
        self::assertNotEmpty($files, 'fluid:schema:generate wrote no schema files');

        foreach ($files as $file) {
            $content = (string) file_get_contents($file);
            if (str_contains($content, 'SvenPet90/KernUx/Components')) {
                return $content;
            }
        }

        self::fail(sprintf(
            'No schema for the KERN-UX namespace among: %s',
            implode(', ', array_map('basename', $files)),
        ));
    }
}
