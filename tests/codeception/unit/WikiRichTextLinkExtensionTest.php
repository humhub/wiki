<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 */

namespace humhub\modules\wiki\tests\codeception\unit;

use humhub\modules\wiki\widgets\WikiRichTextLinkExtension;
use ReflectionMethod;
use tests\codeception\_support\HumHubDbTestCase;

/**
 * The legacy wiki links, e.g. [Label](Page title), see WikiRichTextLinkExtension::parseInternalLinks()
 */
class WikiRichTextLinkExtensionTest extends HumHubDbTestCase
{
    public function testLegacyLinkToUnknownPage(): void
    {
        $this->assertSame('Text [Label](wiki:#) end', $this->parseInternalLinks('Text [Label](Unknown) end'));
        $this->assertSame('[Te\[xt](wiki:#)', $this->parseInternalLinks('[Te\[xt](Unknown "Title")'));
    }

    public function testLegacyLinkStartsAtLastUnescapedBracket(): void
    {
        // As in the rich text renderer of the browser, "[a " is no part of the link
        $this->assertSame('[a [Label](wiki:#)', $this->parseInternalLinks('[a [Label](Unknown)'));
    }

    public function testOtherLinksAreKept(): void
    {
        $text = '[Label](https://www.example.com/page "Title") [Label](./relative) [Label]()';
        $this->assertSame($text, $this->parseInternalLinks($text));
    }

    public function testLongTextWithoutLink(): void
    {
        $texts = [
            // Opening brackets only, the ")" keeps PCRE from rejecting the text right away
            str_repeat('[', 130000) . '])',
            // Unclosed links
            '[a](' . str_repeat('a', 130000),
            '[a](b ' . str_repeat('a', 130000),
            // Many links that are not closed, and a ")" at the end
            str_repeat('[](', 60000) . ' "x"x)',
            str_repeat('[](wiki:', 30000) . ' "x"x)',
        ];

        foreach ($texts as $text) {
            $start = microtime(true);
            $result = $this->parseInternalLinks($text);
            $duration = microtime(true) - $start;

            $this->assertSame(PREG_NO_ERROR, preg_last_error(), substr($text, 0, 20));
            $this->assertSame($text, $result);
            // Takes milliseconds when the pattern is matched in linear time, seconds otherwise
            $this->assertLessThan(0.5, $duration, substr($text, 0, 20));
        }
    }

    private function parseInternalLinks(string $text): string
    {
        return (new ReflectionMethod(WikiRichTextLinkExtension::class, 'parseInternalLinks'))
            ->invoke(new WikiRichTextLinkExtension(), false, $text);
    }
}
