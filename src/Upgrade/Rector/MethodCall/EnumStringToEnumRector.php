<?php

declare(strict_types=1);

namespace BitAndBlack\IdmlCreator\Upgrade\Rector\MethodCall;

use BackedEnum;
use BitAndBlack\IdmlCreator\Content\Color\Gradient;
use BitAndBlack\IdmlCreator\Content\Enum\Color\ColorOverride;
use BitAndBlack\IdmlCreator\Content\Enum\Color\GradientType;
use BitAndBlack\IdmlCreator\Content\Enum\Color\InkType;
use BitAndBlack\IdmlCreator\Content\Enum\Content\ContentType;
use BitAndBlack\IdmlCreator\Content\Enum\Content\EmptyFrameFittingOption;
use BitAndBlack\IdmlCreator\Content\Enum\Content\LocalDisplaySetting;
use BitAndBlack\IdmlCreator\Content\Enum\CornerOptions;
use BitAndBlack\IdmlCreator\Content\Enum\Story\FrameType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\AdornmentOverprint;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\ArrowHead;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\Capitalization;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\DiacriticPosition;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\DigitsType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\EndJoin;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\GlyphForm;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\GridAlignment;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\Kashidas;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\KentenAlignment;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\KentenCharacterSet;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\KentenKind;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\KerningMethod;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\KeyboardDirection;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\KinsokuHangType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\KinsokuType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\LeadingModel;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\ListAlignment;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\OtfFigureStyle;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\ParagraphJustification;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\Position;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\PositionalForm;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\RubyAlignment;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\RubyKentenPosition;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\RubyOverhang;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\RubyParentSpacing;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\RubyType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\RuleWidth;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\SpanColumnType;
use BitAndBlack\IdmlCreator\Content\Enum\Styles\WarichuAlignment;
use BitAndBlack\IdmlCreator\Content\Style\ParagraphStyle;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;
use ReflectionEnum;

final class EnumStringToEnumRector extends AbstractRector
{
    /**
     * @var array<string, class-string<BackedEnum>>
     */
    private const array METHOD_ENUMS = [
        'setCapitalization' => Capitalization::class,
        'setKerningMethod' => KerningMethod::class,
        'setPositionalForm' => PositionalForm::class,
        'setKeyboardDirection' => KeyboardDirection::class,
        'setDigitsType' => DigitsType::class,
        'setKashidas' => Kashidas::class,
        'setDiacriticPosition' => DiacriticPosition::class,
        'setKentenOverprintFill' => AdornmentOverprint::class,
        'setKentenOverprintStroke' => AdornmentOverprint::class,
        'setKentenKind' => KentenKind::class,
        'setKentenAlignment' => KentenAlignment::class,
        'setKentenPosition' => RubyKentenPosition::class,
        'setKentenCharacterSet' => KentenCharacterSet::class,
        'setRubyOverprintFill' => AdornmentOverprint::class,
        'setRubyOverprintStroke' => AdornmentOverprint::class,
        'setRubyType' => RubyType::class,
        'setRubyAlignment' => RubyAlignment::class,
        'setRubyPosition' => RubyKentenPosition::class,
        'setRubyParentSpacing' => RubyParentSpacing::class,
        'setRubyParentOverhangAmount' => RubyOverhang::class,
        'setWarichuAlignment' => WarichuAlignment::class,
        'setGlyphForm' => GlyphForm::class,
        'setOTFFigureStyle' => OtfFigureStyle::class,
        'setRuleAboveWidth' => RuleWidth::class,
        'setRuleBelowWidth' => RuleWidth::class,
        'setEndJoin' => EndJoin::class,
        'setSingleColumn' => SpanColumnType::class,
        'setKinsokuType' => KinsokuType::class,
        'setKinsokuHangType' => KinsokuHangType::class,
        'setGridAlignment' => GridAlignment::class,
        'setLeadingModel' => LeadingModel::class,
        'setBulletsAlignment' => ListAlignment::class,
        'setNumberingAlignment' => ListAlignment::class,
        'setParagraphJustification' => ParagraphJustification::class,
        'setLeftLineEnd' => ArrowHead::class,
        'setRightLineEnd' => ArrowHead::class,
        'setCornerOption' => CornerOptions::class,
        'setLocalDisplaySetting' => LocalDisplaySetting::class,
        'setContentType' => ContentType::class,
        'setInkType' => InkType::class,
        'setColorOverride' => ColorOverride::class,
        'setFittingOnEmptyFrame' => EmptyFrameFittingOption::class,
        'setFrameType' => FrameType::class,
    ];

    /**
     * @var array<string, array<string, class-string<BackedEnum>>>
     */
    private const array CLASS_METHOD_ENUMS = [
        ParagraphStyle::class => [
            'setPosition' => Position::class,
        ],
        Gradient::class => [
            'setType' => GradientType::class,
        ],
    ];

    /**
     * @return array<class-string<Node>>
     */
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

        if (null === $methodName || [] === $node->args) {
            return null;
        }

        $enum = self::METHOD_ENUMS[$methodName] ?? null;

        if (null === $enum) {
            $type = $this->getType($node->var);
            $classNames = $type->getObjectClassNames();

            if (count($classNames) !== 1) {
                return null;
            }

            $enum = self::CLASS_METHOD_ENUMS[$classNames[0]][$methodName] ?? null;
        }

        if (null === $enum) {
            return null;
        }

        $firstArgument = $node->args[0];

        if (!$firstArgument instanceof Arg) {
            return null;
        }

        $argument = $firstArgument->value;

        if ($argument instanceof ClassConstFetch || $argument instanceof StaticCall) {
            return null;
        }

        if ($argument instanceof String_) {
            $reflection = new ReflectionEnum($enum);

            foreach ($reflection->getCases() as $case) {
                if ($case->getBackingValue() !== $argument->value) {
                    continue;
                }

                $firstArgument->value = new ClassConstFetch(
                    new Name($enum),
                    new Identifier($case->getName()),
                );

                return $node;
            }

            return null;
        }

        $firstArgument->value = new StaticCall(
            new Name($enum),
            new Identifier('from'),
            [new Arg($argument)],
        );

        return $node;
    }
}
