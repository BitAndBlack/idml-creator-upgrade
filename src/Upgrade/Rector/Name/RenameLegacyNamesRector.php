<?php

declare(strict_types=1);

namespace BitAndBlack\IdmlCreator\Upgrade\Rector\Name;

use BitAndBlack\IdmlCreator\Content\Attribute\IDMLFromVersion;
use BitAndBlack\IdmlCreator\Content\Attribute\IDMLProperty;
use BitAndBlack\IdmlCreator\Content\Enum\Color;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\ArrowHeadAlignment;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\BalanceRaggedLines;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\BorderBottomOrigin;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\BorderTopOrigin;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\BorderWidth;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\BulletsAndNumberingListType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\Capitalization;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\CharacterAlignment;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\CharacterDirection;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\Composer;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\EndCap;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\EndJoin;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\GridAlignment;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\Justification;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\KerningMethod;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\OtfFigureStyle;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\PageNumberType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\ParagraphBreakType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\ParagraphDirection;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\ParagraphShadingWidth;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\Position;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\PositionalForm;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\ProviderHyphenationStyle;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\SingleWordJustification;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\SpanColumnType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\StartParagraph;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\TabStopAlignment;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\TransformReference;
use BitAndBlack\IdmlCreator\Content\XMLTag;
use PhpParser\Node;
use PhpParser\Node\Name;
use Rector\Rector\AbstractRector;

final class RenameLegacyNamesRector extends AbstractRector
{
    /**
     * @var array<string, string>
     */
    private const array RENAMES = [
        'BitAndBlack\\IdmlCreator\\Content\\Annotation\\IDMLProperty' => IDMLProperty::class,
        'BitAndBlack\\IdmlCreator\\Content\\Annotation\\IDMLFromVersion' => IDMLFromVersion::class,
        'BitAndBlack\\IdmlCreator\\Content\\Tag' => XMLTag::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\Layer\\Color' => Color::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\CharacterStyle\\Position' => Position::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ObjectStyle\\ArrowHeadAlignment' => ArrowHeadAlignment::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ObjectStyle\\EndCap' => EndCap::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ObjectStyle\\EndJoin' => EndJoin::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ObjectStyle\\TransformReference' => TransformReference::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\BalanceRaggedLines' => BalanceRaggedLines::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\BorderBottomOrigin' => BorderBottomOrigin::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\BorderTopOrigin' => BorderTopOrigin::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\BorderWidth' => BorderWidth::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\BulletsAndNumberingListType' => BulletsAndNumberingListType::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\Capitalization' => Capitalization::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\CharacterAlignment' => CharacterAlignment::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\CharacterDirection' => CharacterDirection::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\Composer' => Composer::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\GridAlignment' => GridAlignment::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\Justification' => Justification::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\KerningMethod' => KerningMethod::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\OtfFigureStyle' => OtfFigureStyle::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\PageNumberType' => PageNumberType::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\ParagraphBreakType' => ParagraphBreakType::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\ParagraphDirection' => ParagraphDirection::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\ParagraphShadingWidth' => ParagraphShadingWidth::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\PositionalForm' => PositionalForm::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\ProviderHyphenationStyle' => ProviderHyphenationStyle::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\SingleWordJustification' => SingleWordJustification::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\SpanColumnType' => SpanColumnType::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\StartParagraph' => StartParagraph::class,
        'BitAndBlack\\IdmlCreator\\Content\\Enum\\ParagraphStyle\\TabStopAlignment' => TabStopAlignment::class,
    ];

    public function getNodeTypes(): array
    {
        return [Name::class];
    }

    public function refactor(Node $node): Node|null
    {
        $name = $this->getName($node);

        if (null === $name || !isset(self::RENAMES[$name])) {
            return null;
        }

        return new Name(self::RENAMES[$name]);
    }
}
