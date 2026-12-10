<?php

declare(strict_types=1);

use BitAndBlack\IdmlCreator\Upgrade\Rector\MethodCall\EnumStringToEnumRector;
use BitAndBlack\IdmlCreator\Upgrade\Rector\MethodCall\RenameLegacyMethodRector;
use BitAndBlack\IdmlCreator\Upgrade\Rector\Name\RenameLegacyNamesRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([
        EnumStringToEnumRector::class,
        RenameLegacyMethodRector::class,
        RenameLegacyNamesRector::class,
    ])
;
