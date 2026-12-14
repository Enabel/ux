<?php

/*
 * This file is part of the Enabel UX package.
 * Copyright (c) Enabel <https://enabel.be/>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Enabel\Ux\Tests\Component\Layout;

use Enabel\Ux\Component\Layout\ErrorPage;
use Enabel\Ux\Tests\Kernel\TestKernel;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Exception\MissingOptionsException;
use Twig\Environment;

class ErrorPageTest extends KernelTestCase
{
    // The page as rendered before the "head" and "body_end" blocks existed.
    private const EXPECTED_PAGE = "<!DOCTYPE html>\n"
        ."<html lang=\"en\">\n"
        ."<head>\n"
        ."    <meta charset=\"UTF-8\">\n"
        ."    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n"
        ."    <title>404 — Enabel</title>\n"
        ."    <link rel=\"stylesheet\" href=\"vendor/@enabel/enabel-bootstrap-theme/dist/css/error.min.css\">\n"
        ."</head>\n"
        ."<body>\n"
        ."    <div class=\"bg\"><img src=\"/s.svg\" alt=\"\"></div>\n"
        ."    <div id=\"error\">\n"
        ."        <div class=\"error\">\n"
        ."            <div class=\"code-error\"><h1>404</h1></div>\n"
        ."            <h2>T</h2>\n"
        ."            <p>M</p>\n"
        ."                                    <img class=\"logo\" src=\"/l.png\" alt=\"Enabel\">\n"
        ."        </div>\n"
        ."    </div>\n"
        ."</body>\n"
        ."</html>\n";

    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    public function testComponentCanBeInstantiatedWithRequiredParameters(): void
    {
        $component = new ErrorPage();
        $data = $component->preMount([
            'statusCode' => 404,
            'title' => 'Not Found',
            'message' => 'The page does not exist.',
        ]);

        $component->statusCode = $data['statusCode'];
        $component->title = $data['title'];
        $component->message = $data['message'];
        $component->details = $data['details'];
        $component->backUrl = $data['backUrl'];
        $component->backLabel = $data['backLabel'];
        $component->symbol = $data['symbol'];
        $component->logo = $data['logo'];
        $component->locale = $data['locale'];
        $component->appName = $data['appName'];
        $component->stylesheet = $data['stylesheet'];

        $this->assertSame(404, $component->statusCode);
        $this->assertSame('Not Found', $component->title);
        $this->assertSame('The page does not exist.', $component->message);
        $this->assertNull($component->details);
        $this->assertNull($component->backUrl);
        $this->assertSame('Back to homepage', $component->backLabel);
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $component->symbol);
        $this->assertStringStartsWith('data:image/png;base64,', $component->logo);
        $this->assertSame('en', $component->locale);
        $this->assertSame('Enabel', $component->appName);
        $this->assertSame('vendor/@enabel/enabel-bootstrap-theme/dist/css/error.min.css', $component->stylesheet);
    }

    public function testComponentCanBeInstantiatedWithCustomParameters(): void
    {
        $component = new ErrorPage();
        $data = $component->preMount([
            'statusCode' => 500,
            'title' => 'Server Error',
            'message' => 'Something went wrong.',
            'details' => 'Trace ID: abc-123',
            'backUrl' => '/',
            'backLabel' => 'Return home',
            'symbol' => '/custom/symbol.svg',
            'logo' => '/custom/logo.svg',
            'locale' => 'fr',
            'appName' => 'Impala',
            'stylesheet' => 'css/custom-error.css',
        ]);

        $this->assertSame(500, $data['statusCode']);
        $this->assertSame('Server Error', $data['title']);
        $this->assertSame('Something went wrong.', $data['message']);
        $this->assertSame('Trace ID: abc-123', $data['details']);
        $this->assertSame('/', $data['backUrl']);
        $this->assertSame('Return home', $data['backLabel']);
        $this->assertSame('/custom/symbol.svg', $data['symbol']);
        $this->assertSame('/custom/logo.svg', $data['logo']);
        $this->assertSame('fr', $data['locale']);
        $this->assertSame('Impala', $data['appName']);
        $this->assertSame('css/custom-error.css', $data['stylesheet']);
    }

    public function testMissingStatusCodeThrows(): void
    {
        $this->expectException(MissingOptionsException::class);

        $component = new ErrorPage();
        $component->preMount(['title' => 'Not Found', 'message' => 'Missing']);
    }

    public function testMissingTitleThrows(): void
    {
        $this->expectException(MissingOptionsException::class);

        $component = new ErrorPage();
        $component->preMount(['statusCode' => 404, 'message' => 'Missing']);
    }

    public function testMissingMessageThrows(): void
    {
        $this->expectException(MissingOptionsException::class);

        $component = new ErrorPage();
        $component->preMount(['statusCode' => 404, 'title' => 'Not Found']);
    }

    public function testInvalidStatusCodeTypeThrows(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $component = new ErrorPage();
        $component->preMount([
            'statusCode' => '404',
            'title' => 'Not Found',
            'message' => 'Missing',
        ]);
    }

    public function testInvalidTitleTypeThrows(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $component = new ErrorPage();
        $component->preMount([
            'statusCode' => 404,
            'title' => 404,
            'message' => 'Missing',
        ]);
    }

    public function testInvalidDetailsTypeThrows(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $component = new ErrorPage();
        $component->preMount([
            'statusCode' => 404,
            'title' => 'Not Found',
            'message' => 'Missing',
            'details' => 123,
        ]);
    }

    public function testInvalidBackUrlTypeThrows(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $component = new ErrorPage();
        $component->preMount([
            'statusCode' => 404,
            'title' => 'Not Found',
            'message' => 'Missing',
            'backUrl' => true,
        ]);
    }

    public function testCustomSymbolAndLogoPathsOverrideDataUriDefaults(): void
    {
        $component = new ErrorPage();
        $data = $component->preMount([
            'statusCode' => 404,
            'title' => 'Not Found',
            'message' => 'Missing',
            'symbol' => '/images/custom-symbol.png',
            'logo' => '/images/custom-logo.png',
        ]);

        $this->assertSame('/images/custom-symbol.png', $data['symbol']);
        $this->assertSame('/images/custom-logo.png', $data['logo']);
    }

    public function testPreMountPreservesAdditionalData(): void
    {
        $component = new ErrorPage();
        $data = $component->preMount([
            'statusCode' => 404,
            'title' => 'Not Found',
            'message' => 'Missing',
            'custom_attribute' => 'value',
        ]);

        $this->assertArrayHasKey('custom_attribute', $data);
        $this->assertSame('value', $data['custom_attribute']);
    }

    public function testRenderedPageIsUnchangedWithoutBlocks(): void
    {
        $tag = $this->render('<twig:Enabel:Ux:ErrorPage :statusCode="status_code" title="T" message="M" symbol="/s.svg" logo="/l.png" />', ['status_code' => 404]);
        $function = $this->render("{{ component('Enabel:Ux:ErrorPage', {statusCode: 404, title: 'T', message: 'M', symbol: '/s.svg', logo: '/l.png'}) }}");

        $this->assertSame(self::EXPECTED_PAGE, $tag);
        $this->assertSame(self::EXPECTED_PAGE, $function);
    }

    public function testBlocksAreEmptyByDefault(): void
    {
        $html = $this->render('<twig:Enabel:Ux:ErrorPage :statusCode="404" title="T" message="M" />');

        $this->assertStringContainsString("error.min.css\">\n</head>", $html);
        $this->assertStringContainsString("</div>\n</body>", $html);
    }

    public function testHeadBlockIsRenderedLastInsideHeadAfterTheStylesheet(): void
    {
        $html = $this->render('<twig:Enabel:Ux:ErrorPage :statusCode="404" title="T" message="M"><twig:block name="head"><script type="module" src="/widget.js"></script></twig:block></twig:Enabel:Ux:ErrorPage>');

        $this->assertMatchesRegularExpression('#<link rel="stylesheet" href="[^"]+error\.min\.css"><script type="module" src="/widget\.js"></script>\n</head>#', $html);
        $this->assertSame(1, substr_count($html, '/widget.js'));
    }

    public function testBodyEndBlockIsRenderedImmediatelyBeforeClosingBody(): void
    {
        $html = $this->render('<twig:Enabel:Ux:ErrorPage :statusCode="404" title="T" message="M"><twig:block name="body_end"><aside id="widget">W</aside></twig:block></twig:Enabel:Ux:ErrorPage>');

        $this->assertStringContainsString('</div>'."\n".'<aside id="widget">W</aside></body>', $html);
        $this->assertSame(1, substr_count($html, 'id="widget"'));
    }

    public function testBlocksAreOutputAsWrittenAndSeeTheCallerContext(): void
    {
        $html = $this->render(
            '<twig:Enabel:Ux:ErrorPage :statusCode="status_code" title="T" message="M">'
            .'<twig:block name="head"><meta name="status" content="{{ status_code }}"><meta name="raw" content="{{ raw }}"><script>var a = "<b>";</script></twig:block>'
            .'<twig:block name="body_end"><p>{{ status_code }} {{ raw|raw }}</p></twig:block>'
            .'</twig:Enabel:Ux:ErrorPage>',
            ['status_code' => 503, 'raw' => 'a"<i>'],
        );

        $this->assertStringContainsString('<meta name="status" content="503">', $html);
        $this->assertStringContainsString('<meta name="raw" content="a&quot;&lt;i&gt;">', $html);
        $this->assertStringContainsString('<script>var a = "<b>";</script>', $html);
        $this->assertStringContainsString('<p>503 a"<i></p></body>', $html);
    }

    public function testBothBlocksWorkWithTheComponentTagSyntax(): void
    {
        $html = $this->render(
            "{% component 'Enabel:Ux:ErrorPage' with {statusCode: status_code, title: 'T', message: 'M'} %}"
            .'{% block head %}<link rel="x" href="/h-{{ status_code }}">{% endblock %}'
            .'{% block body_end %}<i id="e-{{ status_code }}"></i>{% endblock %}'
            .'{% endcomponent %}',
            ['status_code' => 500],
        );

        $this->assertStringContainsString('error.min.css"><link rel="x" href="/h-500">'."\n".'</head>', $html);
        $this->assertStringContainsString('<i id="e-500"></i></body>', $html);
    }

    public function testBodyOfTheTagOutsideOfTheNamedBlocksIsNotRendered(): void
    {
        $html = $this->render('<twig:Enabel:Ux:ErrorPage :statusCode="404" title="T" message="M">STRAY</twig:Enabel:Ux:ErrorPage>');

        $this->assertStringNotContainsString('STRAY', $html);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function hostBlocksProvider(): iterable
    {
        $props = "{statusCode: 404, title: 'T', message: 'M'}";
        $calls = [
            'function' => "{{ component('Enabel:Ux:ErrorPage', $props) }}",
            'self-closing tag' => '<twig:Enabel:Ux:ErrorPage :statusCode="404" title="T" message="M" />',
            'tag with a body without named blocks' => '<twig:Enabel:Ux:ErrorPage :statusCode="404" title="T" message="M">STRAY</twig:Enabel:Ux:ErrorPage>',
            'component tag with a body without named blocks' => "{% component 'Enabel:Ux:ErrorPage' with $props %}{% block content %}STRAY{% endblock %}{% endcomponent %}",
        ];

        foreach (['head', 'body_end'] as $block) {
            foreach ($calls as $label => $call) {
                yield "$block, $label" => [$block, $call];
            }
        }
    }

    #[DataProvider('hostBlocksProvider')]
    public function testBlockOfTheHostTemplateWithTheSameNameDoesNotLeakIntoThePage(string $block, string $call): void
    {
        $html = $this->render('{% block '.$block.' %}HOSTBLOCK{% endblock %}'.$call);

        $this->assertSame(1, substr_count($html, 'HOSTBLOCK'));
        $this->assertStringStartsWith('HOSTBLOCK<!DOCTYPE html>', $html);
        $this->assertStringNotContainsString('STRAY', $html);
        $this->assertStringContainsString("error.min.css\">\n</head>", $html);
        $this->assertStringContainsString("</div>\n</body>", $html);
    }

    /**
     * @param array<string, mixed> $context
     */
    private function render(string $template, array $context = []): string
    {
        self::bootKernel();

        /** @var Environment $twig */
        $twig = self::getContainer()->get('twig');

        return $twig->createTemplate($template)->render($context);
    }
}
