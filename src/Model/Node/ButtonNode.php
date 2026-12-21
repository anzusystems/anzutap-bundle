<?php

declare(strict_types=1);

namespace AnzuSystems\AnzutapBundle\Model\Node;

use AnzuSystems\AnzutapBundle\Helper\AnzutapHelper;
use AnzuSystems\AnzutapBundle\Model\Mark\Link;

final class ButtonNode extends Node implements HtmlNodeInterface
{
    public static function getNodeType(): string
    {
        return self::BUTTON;
    }

    public function tag(): array
    {
        $attrs = [];
        if (false === empty($this->getAttrs()[Link::ATTRIBUTE_HREF])) {
            $href = match ($this->getAttrs()[Link::ATTRIBUTE_VARIANT] ?? null) {
                Link::VARIANT_EMAIL => "mailto:{$this->getAttrs()[Link::ATTRIBUTE_HREF]}",
                Link::VARIANT_ANCHOR => "#{$this->getAttrs()[Link::ATTRIBUTE_HREF]}",
                default => $this->getAttrs()[Link::ATTRIBUTE_HREF],
            };
            if (is_string($href) && AnzutapHelper::isAllowedHref($href)) {
                $attrs[Link::ATTRIBUTE_HREF] = $href;
            }
        }
        if ($this->getAttrs()[Link::ATTRIBUTE_EXTERNAL] ?? false) {
            $attrs['target'] = '_blank';
        }
        $rel = AnzutapHelper::buildRel(
            sponsored: (bool) ($this->getAttrs()[Link::ATTRIBUTE_SPONSORED] ?? false),
            nofollow: (bool) ($this->getAttrs()[Link::ATTRIBUTE_NOFOLLOW] ?? false),
        );
        if (is_string($rel) && array_key_exists(Link::ATTRIBUTE_HREF, $attrs)) {
            $attrs['rel'] = $rel;
        }
        if (false === empty($this->getAttrs()['size'])) {
            $attrs['class'] = match ($this->getAttrs()['size']) {
                'small' => 'btn btn--txt-transform-none btn--fs-xxl btn--w-auto btn--padding-m btn--inverse btn--hover-opacity',
                default => 'btn btn--txt-transform-none btn--fs-xxxl btn--w-auto btn--padding-l btn--green btn--hover-opacity',
            };
        }

        return [
            [
                'tag' => 'a',
                'attrs' => $attrs,
            ],
        ];
    }
}
