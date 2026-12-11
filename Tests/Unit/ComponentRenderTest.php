<?php

declare(strict_types=1);

namespace SvenPet90\KernUx\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SvenPet90\KernUx\Components\ComponentCollection;
use TYPO3Fluid\Fluid\View\TemplateView;

/**
 * Pins the KERN-UX markup for the components whose output is more than a wrapper
 * with a class: modifier combinations, accessibility wiring and conditional
 * attributes. Every component is additionally smoke-rendered in ComponentSmokeTest.
 *
 * Rendering runs through standalone Fluid without booting TYPO3, because
 * components are plain Fluid templates — a TYPO3 instance would add runtime but
 * no coverage.
 */
final class ComponentRenderTest extends TestCase
{
    // --- Button -----------------------------------------------------------

    #[DataProvider('buttonSizes')]
    public function testButtonRendersEverySizeModifier(string $size): void
    {
        $html = $this->render(sprintf('<kern:button size="%s">Klick</kern:button>', $size));

        self::assertStringContainsString(sprintf('class="kern-btn kern-btn--primary kern-btn--%s"', $size), $html);
        self::assertStringContainsString('<span class="kern-label">Klick</span>', $html);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function buttonSizes(): array
    {
        return [
            'x-small' => ['x-small'],
            'small' => ['small'],
            'large' => ['large'],
            'x-large' => ['x-large'],
        ];
    }

    public function testButtonRendersAsLink(): void
    {
        $html = $this->render('<kern:button as="a" href="/antrag" variant="secondary">Weiter</kern:button>');

        self::assertStringContainsString('<a class="kern-btn kern-btn--secondary" role="button" href="/antrag">', $html);
    }

    public function testDisabledLinkUsesAriaDisabledInsteadOfDisabledAttribute(): void
    {
        $html = $this->render('<kern:button as="a" href="/x" disabled="{true}">Weiter</kern:button>');

        self::assertStringContainsString('kern-btn kern-btn--primary disabled', $html);
        self::assertStringContainsString('aria-disabled="true"', $html);
        self::assertStringNotContainsString('disabled="disabled"', $html);
    }

    public function testDisabledButtonUsesDisabledAttribute(): void
    {
        $html = $this->render('<kern:button disabled="{true}">Klick</kern:button>');

        self::assertStringContainsString('disabled="disabled"', $html);
        self::assertStringNotContainsString('aria-disabled', $html);
    }

    public function testButtonRendersIconAsSiblingOfTheLabel(): void
    {
        // KERN expects icon and label side by side, not the icon inside the label.
        $html = $this->render('<kern:button variant="secondary" icon="edit">Bearbeiten</kern:button>');

        self::assertStringContainsString(
            '<span class="kern-icon kern-icon--edit" aria-hidden="true"></span><span class="kern-label">Bearbeiten</span>',
            $html,
        );
    }

    public function testIconOnlyButtonPutsScreenReaderClassOnTheLabel(): void
    {
        // KERN-UX 2.10.1 only treats a button as icon-only when no .kern-label
        // outside .kern-sr-only remains, so the class must sit on the label itself.
        $html = $this->render('<kern:button size="x-small" icon="content-copy" srOnly="{true}">Kopieren</kern:button>');

        self::assertStringContainsString('<span class="kern-label kern-sr-only">Kopieren</span>', $html);
    }

    public function testIconOnlyOnMobileUsesTheMobileScreenReaderClass(): void
    {
        $html = $this->render('<kern:button icon="content-copy" srOnlyMobile="{true}">Kopieren</kern:button>');

        self::assertStringContainsString('<span class="kern-label kern-sr-only-mobile">Kopieren</span>', $html);
    }

    public function testButtonWithoutIconKeepsItsPreviousMarkup(): void
    {
        $html = $this->render('<kern:button>Klick</kern:button>');

        self::assertStringNotContainsString('kern-icon', $html);
        self::assertStringContainsString('<span class="kern-label">Klick</span>', $html);
    }

    // --- Header & navigation ----------------------------------------------

    public function testNavbarWrapsTheListInALabelledNavigation(): void
    {
        // KERN puts the list inside a <nav> whose label tells navigations apart.
        $html = $this->render('<kern:navbar label="Hauptnavigation"><kern:navbar.item href="/a">A</kern:navbar.item></kern:navbar>');

        self::assertMatchesRegularExpression('#<nav aria-label="Hauptnavigation">\\s*<ul class="kern-navbar">#', $html);
    }

    public function testNavbarRendersVerticalModifiers(): void
    {
        $html = $this->render('<kern:navbar label="Seite" vertical="{true}" verticalIconSpace="{true}"><kern:navbar.item href="/a">A</kern:navbar.item></kern:navbar>');

        self::assertStringContainsString('class="kern-navbar kern-navbar--vertical kern-navbar--vertical-icon-space"', $html);
    }

    public function testCurrentNavbarItemIsMarkedVisuallyAndForAssistiveTechnology(): void
    {
        // Both at once, so the current page is never marked for sighted users only.
        $html = $this->render('<kern:navbar.item href="/a" current="{true}">A</kern:navbar.item>');

        self::assertStringContainsString('kern-navbar__link--current', $html);
        self::assertStringContainsString('aria-current="page"', $html);
    }

    public function testNavbarItemIsNotCurrentByDefault(): void
    {
        $html = $this->render('<kern:navbar.item href="/a">A</kern:navbar.item>');

        self::assertStringNotContainsString('kern-navbar__link--current', $html);
        self::assertStringNotContainsString('aria-current', $html);
    }

    public function testNavbarItemRendersIconBeforeTheLabel(): void
    {
        $html = $this->render('<kern:navbar.item href="/a" icon="calendar-today">Termin</kern:navbar.item>');

        self::assertStringContainsString(
            '<span class="kern-icon kern-icon--calendar-today" aria-hidden="true"></span><span class="kern-label">Termin</span>',
            $html,
        );
    }

    public function testHeaderDrawsTheDividerWhenAsked(): void
    {
        $html = $this->render('<kern:header borderBottom="{true}">X</kern:header>');

        self::assertStringContainsString('<header class="kern-header kern-header--border-bottom">', $html);
    }

    public function testHeaderHasNoDividerByDefault(): void
    {
        $html = $this->render('<kern:header>X</kern:header>');

        self::assertStringNotContainsString('kern-header--border-bottom', $html);
    }

    // --- Typography -------------------------------------------------------

    public function testLabelCombinesSizeAndSubtle(): void
    {
        $html = $this->render('<kern:label size="small" subtle="{true}">Hinweis</kern:label>');

        self::assertStringContainsString('<span class="kern-label kern-label--small kern-label--subtle">', $html);
    }

    public function testLabelRendersOptionalHint(): void
    {
        $html = $this->render('<kern:label as="label" optional="(optional)">Name</kern:label>');

        self::assertStringContainsString(
            '<label class="kern-label">Name <span class="kern-label__optional">(optional)</span></label>',
            $html,
        );
    }

    public function testHeadingUsesFlatSizeClassWithoutBaseClass(): void
    {
        // KERN heading classes are kern-heading-<size>, not a base plus modifier.
        $html = $this->render('<kern:heading size="x-large" as="h1">Titel</kern:heading>');

        self::assertStringContainsString('<h1 class="kern-heading-x-large">', $html);
    }

    public function testBodyCombinesAllModifiers(): void
    {
        $html = $this->render('<kern:body size="large" bold="{true}" muted="{true}">Text</kern:body>');

        self::assertStringContainsString('class="kern-body kern-body--large kern-body--bold kern-body--muted"', $html);
    }

    public function testLinkCombinesAllModifiers(): void
    {
        $html = $this->render('<kern:link href="/x" size="small" stretched="{true}" noVisitedState="{true}">L</kern:link>');

        self::assertStringContainsString(
            'class="kern-link kern-link--small kern-link--stretched kern-link--no-visited-state" href="/x"',
            $html,
        );
    }

    // --- Content ----------------------------------------------------------

    public function testBadgeRendersIconBeforeLabel(): void
    {
        $html = $this->render('<kern:badge variant="success" size="small" icon="check">Erledigt</kern:badge>');

        self::assertStringContainsString(
            '<span class="kern-badge kern-badge--success kern-badge--small"><span class="kern-icon kern-icon--check" aria-hidden="true"></span><span class="kern-label">Erledigt</span></span>',
            $html,
        );
    }

    public function testDetailsRendersKernMarkup(): void
    {
        $html = $this->render('<kern:details title="Details zur Frist" open="{true}"><p class="kern-body">Inhalt</p></kern:details>');

        self::assertStringContainsString('<details class="kern-details" open>', $html);
        self::assertMatchesRegularExpression(
            '#<summary class="kern-details__header">\s*<span class="kern-title kern-title--small">Details zur Frist</span>\s*</summary>#',
            $html,
        );
    }

    public function testDetailsIsClosedByDefault(): void
    {
        $html = $this->render('<kern:details title="Hilfetext">Inhalt</kern:details>');

        self::assertStringContainsString('<details class="kern-details">', $html);
    }

    public function testDetailsSummaryUsesTitleClass(): void
    {
        // KERN styles .kern-title inside kern-details__header; the details CSS
        // does not reference .kern-label at all.
        $html = $this->render('<kern:details title="Frist">Inhalt</kern:details>');

        self::assertStringContainsString('<span class="kern-title kern-title--small">Frist</span>', $html);
        self::assertStringNotContainsString('kern-label', $html);
    }

    public function testDetailsGroupRenders(): void
    {
        // kern-details-group was added in KERN-UX 2.9.
        $html = $this->render('<kern:details.group><kern:details title="A">1</kern:details></kern:details.group>');

        self::assertStringContainsString('<div class="kern-details-group">', $html);
        self::assertStringContainsString('<details class="kern-details">', $html);
    }

    public function testAlertTitleDefaultsToParagraph(): void
    {
        // KERN-UX 2.9: an alert title without following content is not a heading
        // (BITV 9.1.3.1a), so it must not render a heading element or role.
        $html = $this->render('<kern:alert.title>Hinweis</kern:alert.title>');

        self::assertStringContainsString('<p class="kern-title">Hinweis</p>', $html);
        self::assertStringNotContainsString('role="heading"', $html);
    }

    public function testAlertTitleStillAllowsAHeadingWhenItStructuresContent(): void
    {
        $html = $this->render('<kern:alert.title as="h2" id="t">Hinweis</kern:alert.title>');

        self::assertStringContainsString('<h2 class="kern-title" id="t">Hinweis</h2>', $html);
    }

    #[DataProvider('inputWidths')]
    public function testInputRendersWidthModifierOnTheControl(string $width): void
    {
        // KERN-UX 2.9 added 5/10/20/30 next to the existing 2 and 4. The modifier
        // belongs on the control, not on the kern-form-input wrapper.
        $html = $this->render(sprintf('<kern:text label="L" name="n" width="%s" />', $width));

        self::assertStringContainsString(
            sprintf('class="kern-form-input__input kern-form-input__input--width-%s"', $width),
            $html,
        );
    }

    /**
     * @return array<string, array{string}>
     */
    public static function inputWidths(): array
    {
        return array_combine(
            $widths = ['2', '4', '5', '10', '20', '30'],
            array_map(static fn (string $w): array => [$w], $widths),
        );
    }

    public function testInputWidthCombinesWithErrorState(): void
    {
        $html = $this->render('<kern:text label="L" name="n" error="e" width="5" />');

        self::assertStringContainsString(
            'kern-form-input__input kern-form-input__input--error kern-form-input__input--width-5',
            $html,
        );
    }

    #[DataProvider('inputTypes')]
    public function testEveryNamedInputForwardsWidth(string $tag, string $type): void
    {
        // The wrappers delegate to Input, so a forgotten pass-through would be
        // silent otherwise.
        $html = $this->render(sprintf('<kern:%s label="L" name="n" width="10" />', $tag));

        self::assertStringContainsString('kern-form-input__input--width-10', $html, $tag.' drops width');
    }

    public function testTextareaSupportsWidthModifier(): void
    {
        $html = $this->render('<kern:textarea label="L" name="n" width="20" />');

        self::assertStringContainsString('kern-form-input__input--width-20', $html);
    }

    public function testDialogHeaderRendersCloseButtonWithScreenReaderLabel(): void
    {
        $html = $this->render('<kern:dialog.header title="Titel" id="t" />');

        self::assertStringContainsString('<h2 class="kern-title kern-title--large" id="t">Titel</h2>', $html);
        self::assertStringContainsString('<span class="kern-sr-only">Schließen</span>', $html);
    }

    public function testTableWrapsInResponsiveContainerOnlyWhenRequested(): void
    {
        $responsive = $this->render('<kern:table responsive="{true}">X</kern:table>');
        $plain = $this->render('<kern:table>X</kern:table>');

        self::assertStringContainsString('<div class="kern-table-responsive" tabindex="0">', $responsive);
        self::assertStringNotContainsString('kern-table-responsive', $plain);
    }

    // --- Data -------------------------------------------------------------

    public function testSummaryPlacesNumberInsideTitleWrapper(): void
    {
        $html = $this->render('<kern:summary number="1" title="Angaben zur Person" id="s1">B</kern:summary>');

        // KERN-UX 2.7 moved kern-number into the h3 (kern-summary__title-wrapper).
        self::assertStringContainsString(
            '<h3 class="kern-title kern-title--small kern-summary__title-wrapper" id="s1"><span class="kern-number">1</span><span>Angaben zur Person</span></h3>',
            $html,
        );
    }

    public function testSummaryWithoutNumberOmitsTitleWrapper(): void
    {
        $html = $this->render('<kern:summary title="Angaben">B</kern:summary>');

        self::assertStringContainsString('<h3 class="kern-title kern-title--small">Angaben</h3>', $html);
    }

    public function testTaskListItemUsesContentWrapper(): void
    {
        $html = $this->render('<kern:taskList.item number="1" title="Angaben" href="/x" id="t">S</kern:taskList.item>');

        // KERN-UX 2.7 wraps number + text inside the link.
        self::assertStringContainsString(
            '<a href="/x" class="kern-link kern-link--stretched kern-task-list__content-wrapper" aria-describedby="t-status"><span class="kern-number">1</span><span>Angaben</span></a>',
            $html,
        );
    }

    // --- Forms ------------------------------------------------------------

    /**
     * The named input components delegate to the shared Input component, so this
     * also covers that the delegation passes every argument through.
     */
    #[DataProvider('inputTypes')]
    public function testNamedInputRendersItsType(string $tag, string $type): void
    {
        $html = $this->render(sprintf('<kern:%s label="L" name="n" />', $tag));

        self::assertStringContainsString(sprintf('type="%s"', $type), $html);
        self::assertStringContainsString('<label class="kern-label" for="n">L</label>', $html);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function inputTypes(): array
    {
        return [
            'text' => ['text', 'text'],
            'email' => ['email', 'email'],
            'tel' => ['tel', 'tel'],
            'url' => ['url', 'url'],
            'number' => ['number', 'number'],
            'password' => ['password', 'password'],
            'date' => ['date', 'date'],
            'file' => ['file', 'file'],
        ];
    }

    public function testInputWiresHintAndErrorViaAriaDescribedby(): void
    {
        $html = $this->render('<kern:text label="L" name="n" hint="h" error="e" />');

        self::assertStringContainsString('aria-describedby="n-hint n-error"', $html);
        self::assertStringContainsString('aria-invalid="true"', $html);
        self::assertStringContainsString('<div class="kern-hint" id="n-hint">h</div>', $html);
        self::assertStringContainsString('<p class="kern-error" id="n-error">', $html);
        self::assertStringContainsString('kern-form-input--error', $html);
    }

    public function testInputWiresHintAloneWithoutTrailingSeparator(): void
    {
        $html = $this->render('<kern:text label="L" name="n" hint="h" />');

        self::assertStringContainsString('aria-describedby="n-hint"', $html);
    }

    public function testInputOmitsAriaDescribedbyWithoutHintOrError(): void
    {
        $html = $this->render('<kern:text label="L" name="n" />');

        self::assertStringNotContainsString('aria-describedby', $html);
    }

    public function testInputIdFallsBackToName(): void
    {
        $html = $this->render('<kern:text label="L" name="vorname" />');

        self::assertStringContainsString('id="vorname"', $html);
        self::assertStringContainsString('for="vorname"', $html);
    }

    public function testNumberInputKeepsZeroValue(): void
    {
        // A falsy-but-meaningful value must still be rendered.
        $html = $this->render('<kern:number label="L" name="n" value="0" />');

        self::assertStringContainsString('value="0"', $html);
    }

    public function testRadioIdCombinesNameAndValue(): void
    {
        $html = $this->render('<kern:radio label="L" name="anrede" value="frau" />');

        self::assertStringContainsString('id="anrede-frau"', $html);
        self::assertStringContainsString('for="anrede-frau"', $html);
    }

    public function testTextareaRendersValueAsContent(): void
    {
        $html = $this->render('<kern:textarea label="L" name="n" value="Inhalt" rows="3" />');

        self::assertStringContainsString('rows="3"', $html);
        self::assertStringContainsString('>Inhalt</textarea>', $html);
    }

    public function testFieldsetWiresHintAndError(): void
    {
        $html = $this->render('<kern:fieldset legend="L" id="f" hint="h" error="e" horizontal="{true}">B</kern:fieldset>');

        self::assertStringContainsString('class="kern-fieldset kern-fieldset--error" aria-describedby="f-hint f-error"', $html);
        self::assertStringContainsString('kern-fieldset__body kern-fieldset__body--horizontal', $html);
    }

    // --- Kopfzeile --------------------------------------------------------

    public function testKopfzeileRendersWebComponentAttributes(): void
    {
        $html = $this->render('<kern:kopfzeile fluid="{true}" theme="dark" label="L" />');

        self::assertStringContainsString('<kern-kopfzeile fluid theme="dark">L</kern-kopfzeile>', $html);
        // The usage hint is a Fluid comment and must not reach the output.
        self::assertStringNotContainsString('<!--', $html);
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
