<?php

declare(strict_types=1);

namespace SvenPet90\KernUx\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SvenPet90\KernUx\Components\ComponentCollection;
use TYPO3Fluid\Fluid\View\TemplateView;

/**
 * Renders every component in the collection with its required arguments filled in.
 *
 * Components are discovered from the file system rather than listed by hand, so a
 * newly added component is covered the moment its template exists — and a template
 * with a syntax error fails here instead of in a project.
 */
final class ComponentSmokeTest extends TestCase
{
    private const COMPONENTS = __DIR__.'/../../Resources/Private/Components';

    #[DataProvider('components')]
    public function testComponentRenders(string $tag): void
    {
        $collection = new ComponentCollection();

        $attributes = '';
        foreach ($collection->getComponentDefinition($tag)->getArgumentDefinitions() as $argument) {
            if ($argument->isRequired()) {
                $attributes .= sprintf(' %s="smoke"', $argument->getName());
            }
        }

        $html = $this->render(sprintf('<kern:%s%s>Inhalt</kern:%s>', $tag, $attributes, $tag));

        self::assertNotSame('', trim($html), sprintf('<kern:%s> rendered empty output', $tag));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function components(): array
    {
        $files = glob(self::COMPONENTS.'/{*,*/*}/*.fluid.html', \GLOB_BRACE) ?: [];
        $root = realpath(self::COMPONENTS).'/';

        $cases = [];
        foreach ($files as $file) {
            // Resources/Private/Components/Alert/Title/Title.fluid.html -> alert.title
            $relative = substr((string) realpath($file), \strlen($root));
            $fragments = explode('/', \dirname($relative));
            $tag = implode('.', array_map(lcfirst(...), $fragments));
            $cases[$tag] = [$tag];
        }
        ksort($cases);

        return $cases;
    }

    private function render(string $body): string
    {
        $view = new TemplateView();
        // Matches how TYPO3 registers the collection via Configuration/Fluid/Namespaces.php.
        $view->getRenderingContext()->getViewHelperResolver()->addNamespace('kern', ComponentCollection::class);
        $view->getRenderingContext()->getTemplatePaths()->setTemplateSource($body);

        return $view->render();
    }
}
