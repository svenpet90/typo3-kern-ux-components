# Getting started

This extension provides Fluid components based on the **design** of
[KERN-UX 2.10](https://www.kern-ux.de/) components. It ships markup only — the KERN-UX
stylesheet has to be loaded separately.

## 1. Install the extension

```sh
composer require svenpet90/typo3-kern-ux-components
```

## 2. Load the KERN-UX stylesheet

Follow the
[official KERN-UX documentation](https://www.kern-ux.de/design-system/erste-schritte/entwicklerinnen/einbinden-von-kern),
or add the CDN build to your page setup:

```typoscript
page.includeCSS {
    kern = https://cdn.jsdelivr.net/npm/@kern-ux/native/dist/kern.min.css
    kern.external = 1
    kernFonts = https://cdn.jsdelivr.net/npm/@kern-ux/native/dist/fonts/fira-sans.css
    kernFonts.external = 1
}
```

If you build assets yourself, import them in your stylesheet instead:

```css
@import "@kern-ux/native/dist/kern.min.css";
@import "@kern-ux/native/dist/fonts/fira-sans.css";
```

## 3. Use the components

```html
<kern:button variant="primary">Antrag starten</kern:button>
```

## IDE autocompletion (TYPO3 v14)

TYPO3 v14 generates XSD schemas for components, which PhpStorm picks up automatically:

```sh
vendor/bin/typo3 fluid:schema:generate
```

Schemas are written to `var/transient/`.
