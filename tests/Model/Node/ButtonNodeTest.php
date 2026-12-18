<?php

declare(strict_types=1);

namespace AnzuSystems\AnzutapBundle\Tests\Model\Node;

use AnzuSystems\AnzutapBundle\AnzutapApp;
use AnzuSystems\AnzutapBundle\Model\Mark\Link;
use AnzuSystems\AnzutapBundle\Model\Node\ButtonNode;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ButtonNodeTest extends TestCase
{
    private const string HREF = 'https://www.sme.sk/';
    private const string REL_ATTRIBUTE = 'rel';

    #[DataProvider('tagDataProvider')]
    public function testTag(array $attrs, array $expectedTagAttrs): void
    {
        $this->assertSame(
            [['tag' => 'a', 'attrs' => $expectedTagAttrs]],
            new ButtonNode()->setAttrs($attrs)->tag(),
        );
    }

    public static function tagDataProvider(): array
    {
        return [
            'sponsored and nofollow after the target' => [
                [
                    Link::ATTRIBUTE_HREF => self::HREF,
                    Link::ATTRIBUTE_EXTERNAL => true,
                    Link::ATTRIBUTE_SPONSORED => true,
                    Link::ATTRIBUTE_NOFOLLOW => true,
                ],
                [
                    Link::ATTRIBUTE_HREF => self::HREF,
                    'target' => '_blank',
                    self::REL_ATTRIBUTE => 'sponsored nofollow',
                ],
            ],
            'nofollow only' => [
                [
                    Link::ATTRIBUTE_HREF => self::HREF,
                    Link::ATTRIBUTE_NOFOLLOW => true,
                ],
                [
                    Link::ATTRIBUTE_HREF => self::HREF,
                    self::REL_ATTRIBUTE => Link::ATTRIBUTE_NOFOLLOW,
                ],
            ],
            'no rel without flags' => [
                [
                    Link::ATTRIBUTE_HREF => self::HREF,
                    Link::ATTRIBUTE_NOFOLLOW => false,
                ],
                [
                    Link::ATTRIBUTE_HREF => self::HREF,
                ],
            ],
            'no rel with a javascript href' => [
                [
                    Link::ATTRIBUTE_HREF => 'javascript:void(0)',
                    Link::ATTRIBUTE_SPONSORED => true,
                    Link::ATTRIBUTE_NOFOLLOW => true,
                ],
                [],
            ],
            'no rel with an empty href' => [
                [
                    Link::ATTRIBUTE_HREF => AnzutapApp::EMPTY_STRING,
                    Link::ATTRIBUTE_SPONSORED => true,
                    Link::ATTRIBUTE_NOFOLLOW => true,
                ],
                [],
            ],
        ];
    }
}
