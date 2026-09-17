<?php

declare(strict_types=1);

/*
 * Registers the "kern" tag prefix globally, so templates can use <kern:button />
 * without declaring an xmlns. Projects that prefer an explicit import can drop
 * this and use the xmlns form documented in the README instead.
 */
return [
    'kern' => [
        'SvenPet90\\KernUx\\Components\\ComponentCollection',
    ],
];
