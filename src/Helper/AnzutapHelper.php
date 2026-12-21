<?php

declare(strict_types=1);

namespace AnzuSystems\AnzutapBundle\Helper;

use AnzuSystems\AnzutapBundle\Model\Mark\Link;
use AnzuSystems\AnzutapBundle\Model\Node\NodeInterface;
use function Symfony\Component\String\b;

// TODO move this to NodeInterface/AbstractNode
final class AnzutapHelper
{
    private const array ALLOWED_HREF_SCHEMES = ['http', 'https', 'mailto', 'tel'];
    private const string REL_SEPARATOR = ' ';

    public static function escapeAttribute(string $value): string
    {
        // Stored values may carry entities ("&amp;") that browsers decoded when rendered raw; decoding keeps them and
        // escaping leaves none active. References html_entity_decode() skips ("&#150;", "&#38b") now show literally.
        return htmlspecialchars(self::decodeAttribute($value));
    }

    public static function isAllowedHref(string $href): bool
    {
        // Browsers drop control characters and whitespace from a URL, so "java\tscript:" still runs as javascript.
        $scheme = b(self::decodeAttribute($href))
            ->replaceMatches('/[\x00-\x20\x7F]/', '')
            ->lower()
            ->match('/^([a-z][a-z\d+.\-]*):/')[1] ?? null;

        return null === $scheme || in_array($scheme, self::ALLOWED_HREF_SCHEMES, true);
    }

    public static function buildRel(bool $sponsored, bool $nofollow): ?string
    {
        $rel = array_filter([
            $sponsored ? Link::ATTRIBUTE_SPONSORED : null,
            $nofollow ? Link::ATTRIBUTE_NOFOLLOW : null,
        ]);
        if ([] === $rel) {
            return null;
        }

        return implode(self::REL_SEPARATOR, $rel);
    }

    private static function decodeAttribute(string $value): string
    {
        return html_entity_decode($value, ENT_QUOTES | ENT_HTML5);
    }

    public static function getNodeIndex(NodeInterface $root, NodeInterface $node): int|null
    {
        $index = array_search($node, $root->getContent(), true);

        return is_int($index) ? $index : null;
    }

    public static function getNodeTextCharCount(NodeInterface $node): int
    {
        return mb_strlen($node->getNodeText() ?? '');
    }
}
