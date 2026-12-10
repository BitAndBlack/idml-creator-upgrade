# IDML-Creator Upgrade

Rector migration rules for upgrading applications to Bit&Black IDML-Creator 6.0.

## Usage

Install this package in the application using IDML-Creator:

```shell
composer require bitandblack/idml-creator-upgrade --dev
```

Add the migration set to the application's `rector.php`:

```php
<?php

use BitAndBlack\IdmlCreator\Upgrade\Set\IdmlCreatorSetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withSets([
        IdmlCreatorSetList::IDML_CREATOR_60,
    ]);
```

Run Rector and review the result:

```shell
vendor/bin/rector
```

The set migrates renamed namespaces, deprecated factory methods, and enum
arguments. Calls involving `null`, unknown enum values, removed APIs without a
direct replacement, or `Property::getAnnotations()` require manual review.
