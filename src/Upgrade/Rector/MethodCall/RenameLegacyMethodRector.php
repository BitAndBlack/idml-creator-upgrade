<?php

declare(strict_types=1);

namespace BitAndBlack\IdmlCreator\Upgrade\Rector\MethodCall;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Identifier;
use Rector\Rector\AbstractRector;

final class RenameLegacyMethodRector extends AbstractRector
{
    /**
     * @var array<string, string>
     */
    private const array RENAMES = [
        'createTag' => 'createXmlTag',
        'createPreference' => 'getPreference',
        'createDesignMap' => 'getDesignMap',
        'setTag' => 'addXmlTag',
    ];

    public function getNodeTypes(): array
    {
        return [MethodCall::class, NullsafeMethodCall::class];
    }

    /**
     * @param MethodCall|NullsafeMethodCall $node
     */
    public function refactor(Node $node): Node|null
    {
        $methodName = $this->getName($node->name);

        if (null === $methodName || !isset(self::RENAMES[$methodName])) {
            return null;
        }

        $node->name = new Identifier(self::RENAMES[$methodName]);

        return $node;
    }
}
