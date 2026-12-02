<?php

declare(strict_types=1);

namespace AnzuSystems\AnzutapBundle\Tests\Anzutap;

use AnzuSystems\AnzutapBundle\Editor\AnzutapEditor;
use AnzuSystems\AnzutapBundle\Tests\AnzuKernelTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class AnzutapTransformerTest extends AnzuKernelTestCase
{
    private AnzutapEditor $editor;

    protected function setUp(): void
    {
        $this->editor = static::getContainer()->get('anzu_systems_anzutap.editor.test');
    }

    #[DataProvider('transformerDataProvider')]
    public function testTransformer(string $html, array $anzuTap): void
    {
        $body = $this->editor->transform($html);
        $this->assertEqualsCanonicalizing($anzuTap, $body->getAnzutapBody()->toArray());
    }

    public static function transformerDataProvider(): array
    {
        return [
            [
                'html' => '<h2><h2>what <i>is</i> that</h2></h2>',
                'anzuTap' => [
                    'type' => 'doc',
                    'content' => [
                        [
                            'type' => 'heading',
                            'attrs' => [
                                'level' => 3,
                            ],
                            'content' => [
                                [
                                    'type' => 'text',
                                    'text' => 'what ',
                                ],
                                [
                                    'type' => 'text',
                                    'text' => 'is',
                                    'marks' => [
                                        ['type' => 'italic'],
                                    ],
                                ],
                                [
                                    'type' => 'text',
                                    'text' => ' that',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'html' => '<ul><li>coze</li><li><hr></li></ul>',
                'anzuTap' => [
                    'type' => 'doc',
                    'content' => [
                        [
                            'type' => 'bulletList',
                            'content' => [
                                [
                                    'type' => 'listItem',
                                    'content' => [
                                        [
                                            'type' => 'paragraph',
                                            'content' => [
                                                [
                                                    'type' => 'text',
                                                    'text' => 'coze',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'type' => 'listItem',
                                    'content' => [
                                        [
                                            'type' => 'paragraph',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'type' => 'horizontalRule',
                        ],
                    ],
                ],
            ],
            [
                'html' => '<b><p>Joseph</p></b>',
                'anzuTap' => [
                    'type' => 'doc',
                    'content' => [
                        [
                            'type' => 'paragraph',
                            'content' => [
                                [
                                    'type' => 'text',
                                    'text' => 'Joseph',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'html' => '<p><url href="#1">Anchor link</url><anchor name="1"></anchor></p>',
                'anzuTap' => ['type' => 'doc', 'content' => [
                    [
                        'type' => 'paragraph',
                        'attrs' => [
                            'anchor' => 'pp-1',
                        ],
                        'content' => [
                            ['type' => 'text', 'marks' => [
                                ['type' => 'link', 'attrs' => [
                                    'variant' => 'anchor',
                                    'href' => 'pp-1',
                                    'nofollow' => false,
                                    'external' => false,
                                ]],
                            ],
                                'text' => 'Anchor link',
                            ],
                        ],
                    ],
                ]],
            ],
            [
                'html' => '<p><ul></ul></p>',
                'anzuTap' => ['type' => 'doc', 'content' => [
                    [
                        'type' => 'paragraph',
                    ],
                ]],
            ],
            [
                'html' => '<p><ul><li>Item</li></ul></p>',
                'anzuTap' => ['type' => 'doc', 'content' => [
                    [
                        'type' => 'paragraph',
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            [
                                                'type' => 'text',
                                                'text' => 'Item',
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ]],
            ],
            'script and style content is dropped, paragraphs around them are kept' => [
                'html' => '<p>kept before</p><script>var dropped = "<b>";</script><style>.dropped{color:red}</style><p>kept after</p>',
                'anzuTap' => ['type' => 'doc', 'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => 'kept before',
                            ],
                        ],
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => 'kept after',
                            ],
                        ],
                    ],
                ]],
            ],
            'script content inside a paragraph is dropped, text around it is kept' => [
                'html' => '<p>kept before <script>dropped();</script>kept after</p>',
                'anzuTap' => ['type' => 'doc', 'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => 'kept before ',
                            ],
                            [
                                'type' => 'text',
                                'text' => 'kept after',
                            ],
                        ],
                    ],
                ]],
            ],
            'CDATA written in the HTML text is kept as text' => [
                'html' => '<p>kept <![CDATA[kept]]> kept</p>',
                'anzuTap' => ['type' => 'doc', 'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => 'kept <![CDATA[kept]]> kept',
                            ],
                        ],
                    ],
                ]],
            ],
        ];
    }
}
