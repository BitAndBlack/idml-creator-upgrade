[![PHP from Packagist](https://img.shields.io/packagist/php-v/bitandblack/idml-creator-upgrade)](http://www.php.net)
[![Latest Stable Version](https://poser.pugx.org/bitandblack/idml-creator-upgrade/v/stable)](https://packagist.org/packages/bitandblack/idml-creator-upgrade)
[![Total Downloads](https://poser.pugx.org/bitandblack/idml-creator-upgrade/downloads)](https://packagist.org/packages/bitandblack/idml-creator-upgrade)
[![License](https://poser.pugx.org/bitandblack/idml-creator-upgrade/license)](https://packagist.org/packages/bitandblack/idml-creator-upgrade)

<p align="center">
    <a href="https://www.bitandblack.com" target="_blank">
        <img src="https://www.bitandblack.com/build/images/BitAndBlack-Logo-Full.png" alt="Bit&Black Logo" width="400">
    </a>
</p>

# Bit&Black IDML-Creator Upgrade

Rector migration rules for upgrading applications to [Bit&Black IDML-Creator](https://www.idml.dev/en/idml-creator-php.html) 6.0.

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
    ])
;
```

Run Rector and review the result:

```shell
vendor/bin/rector
```

The set migrates renamed namespaces, deprecated factory methods, and enum
arguments. Calls involving `null`, unknown enum values, removed APIs without a
direct replacement, or `Property::getAnnotations()` require manual review.
