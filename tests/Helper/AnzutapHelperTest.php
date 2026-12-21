<?php

declare(strict_types=1);

namespace AnzuSystems\AnzutapBundle\Tests\Helper;

use AnzuSystems\AnzutapBundle\Helper\AnzutapHelper;
use AnzuSystems\AnzutapBundle\Model\Mark\Link;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AnzutapHelperTest extends TestCase
{
    #[DataProvider('buildRelDataProvider')]
    public function testBuildRel(bool $sponsored, bool $nofollow, ?string $expectedRel): void
    {
        $this->assertSame($expectedRel, AnzutapHelper::buildRel(sponsored: $sponsored, nofollow: $nofollow));
    }

    public static function buildRelDataProvider(): array
    {
        return [
            'sponsored and nofollow' => [true, true, 'sponsored nofollow'],
            'sponsored only' => [true, false, Link::ATTRIBUTE_SPONSORED],
            'nofollow only' => [false, true, Link::ATTRIBUTE_NOFOLLOW],
            'neither' => [false, false, null],
        ];
    }
}
