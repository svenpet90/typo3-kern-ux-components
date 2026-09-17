<?php

declare(strict_types=1);

use SvenPet90\KernUx\Components\ComponentCollection;
use TYPO3\CMS\Core\Information\Typo3Version;

defined('TYPO3') or die();

// TYPO3 v14 registers the "kern" prefix declaratively through
// Configuration/Fluid/Namespaces.php. That mechanism does not exist in v13 —
// there, global Fluid namespaces come from TYPO3_CONF_VARS, and without this the
// prefix is unknown unless every template declares an xmlns.
//
// v14 still merges TYPO3_CONF_VARS but has deprecated doing so (removal in v15),
// so the fallback stays limited to v13.
if ((new Typo3Version())->getMajorVersion() < 14) {
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['fluid']['namespaces']['kern'][] = ComponentCollection::class;
}
