<?php

declare(strict_types=1);

namespace AnzuSystems\AnzutapBundle\Tests\Model\Mark;

use AnzuSystems\AnzutapBundle\Model\Mark\Link;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class LinkTest extends TestCase
{
    private const string HREF = 'https://www.sme.sk/';
    private const string REL_ATTRIBUTE = 'rel';
    private const string CLASS_ATTRIBUTE = 'class';
    private const string LINK_CLASS = 'link--underline';

    #[DataProvider('tagDataProvider')]
    public function testTag(array $markAttrs, array $expectedTagAttrs): void
    {
        $this->assertSame(
            [['tag' => 'a', 'attrs' => $expectedTagAttrs]],
            new Link()->setAttrs($markAttrs)->tag(),
        );
    }

    public static function tagDataProvider(): array
    {
        return [
            'sponsored and nofollow' => [
                [
                    Link::ATTRIBUTE_HREF => self::HREF,
                    Link::ATTRIBUTE_SPONSORED => true,
                    Link::ATTRIBUTE_NOFOLLOW => true,
                ],
                [
                    self::REL_ATTRIBUTE => 'sponsored nofollow',
                    self::CLASS_ATTRIBUTE => self::LINK_CLASS,
                    Link::ATTRIBUTE_HREF => self::HREF,
                ],
            ],
            'nofollow only' => [
                [
                    Link::ATTRIBUTE_HREF => self::HREF,
                    Link::ATTRIBUTE_NOFOLLOW => true,
                ],
                [
                    self::REL_ATTRIBUTE => Link::ATTRIBUTE_NOFOLLOW,
                    self::CLASS_ATTRIBUTE => self::LINK_CLASS,
                    Link::ATTRIBUTE_HREF => self::HREF,
                ],
            ],
            'neither' => [
                [
                    Link::ATTRIBUTE_HREF => self::HREF,
                    Link::ATTRIBUTE_NOFOLLOW => false,
                ],
                [
                    self::CLASS_ATTRIBUTE => self::LINK_CLASS,
                    Link::ATTRIBUTE_HREF => self::HREF,
                ],
            ],
        ];
    }
}
