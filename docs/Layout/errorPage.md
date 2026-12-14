# ErrorPage Component

## Description

A full-page error layout for Symfony's TwigBundle exception templates (`error.html.twig`, `error404.html.twig`, `error500.html.twig`, etc.). Replaces the abandoned `@EnabelLayout/error/base.html.twig` from `enabel/layout-bundle`.

The component renders the full `<!DOCTYPE html>` page (it intentionally does **not** extend `base.html.twig` — error pages must keep working even when the asset pipeline is broken) and emits the markup expected by the theme stylesheet shipped at `@enabel/enabel-bootstrap-theme/dist/css/error.min.css`.

## Pre-requisite

The CSS that styles the error page is shipped by the Enabel Bootstrap Theme. Flex adds it to your importmap when
installing or updating this bundle. If it is missing (apps installed before 2.9), add it by hand:

```bash
symfony console importmap:require "@enabel/enabel-bootstrap-theme/dist/css/error.min.css"
```

If you serve the theme through a different path, override the `stylesheet` parameter (see below).

> [!NOTE]
> The default `symbol` and `logo` ship as `data:` URIs embedded in the component — the consuming app does not need to provide any image asset. To use a custom logo, pass a path (resolved through `asset()`) or your own `data:` URI; the template detects the prefix automatically.

## Parameters

| Parameter    | Type      | Description                                                              | Default                                                                  |
|:-------------|:----------|:-------------------------------------------------------------------------|:-------------------------------------------------------------------------|
| `statusCode` | `int`     | HTTP status code displayed as the big number (**required**)              | —                                                                        |
| `title`      | `string`  | Heading shown below the status code (**required**)                       | —                                                                        |
| `message`    | `string`  | Body paragraph explaining the error (**required**)                       | —                                                                        |
| `details`    | `?string` | Optional small print (trace IDs, technical details)                      | `null`                                                                   |
| `backUrl`    | `?string` | URL of the "back home" button. Button is hidden when `null`              | `null`                                                                   |
| `backLabel`  | `string`  | Label of the "back home" button                                          | `'Back to homepage'`                                                     |
| `symbol`     | `string`  | Watermark image. Accepts a `data:` URI (rendered as-is) or an asset path passed to `asset()` | Enabel mark embedded as `data:image/svg+xml;base64,…`                    |
| `logo`       | `string`  | Bottom logo. Same `data:` vs asset path resolution as `symbol`                               | Enabel logo embedded as `data:image/png;base64,…`                        |
| `locale`     | `string`  | Value used for `<html lang>`                                             | `'en'`                                                                   |
| `appName`    | `string`  | Application name used in the `<title>` tag and logo `alt`                | `'Enabel'`                                                               |
| `stylesheet` | `string`  | Path passed to `asset()` for the error CSS                               | `'vendor/@enabel/enabel-bootstrap-theme/dist/css/error.min.css'`         |

## Usage

### Minimal 404 page

```twig
{# templates/bundles/TwigBundle/Exception/error404.html.twig #}
{{ component('Enabel:Ux:ErrorPage', {
    statusCode: 404,
    title: 'app.error.404.title'|trans,
    message: 'app.error.404.message'|trans,
}) }}
```

### With a custom logo (asset path)

```twig
{# templates/bundles/TwigBundle/Exception/error404.html.twig #}
{{ component('Enabel:Ux:ErrorPage', {
    statusCode: 404,
    title: 'app.error.404.title'|trans,
    message: 'app.error.404.message'|trans,
    symbol: '/images/my-symbol.png',
    logo: '/images/my-logo.png',
}) }}
```

### With back button and localized labels

```twig
{# templates/bundles/TwigBundle/Exception/error404.html.twig #}
{{ component('Enabel:Ux:ErrorPage', {
    statusCode: 404,
    title: 'app.error.404.title'|trans,
    message: 'app.error.404.message'|trans,
    backUrl: path('app_home'),
    backLabel: 'app.error.btn.backhome'|trans,
    locale: app.request.locale,
    appName: 'app.name'|trans,
}) }}
```

### Generic error template with optional debug details

```twig
{# templates/bundles/TwigBundle/Exception/error.html.twig #}
{{ component('Enabel:Ux:ErrorPage', {
    statusCode: status_code,
    title: status_text,
    message: 'app.error.generic.message'|trans,
    details: app.environment == 'dev' ? exception.message : null,
    backUrl: path('app_home'),
}) }}
```

> [!TIP]
> On 5xx pages, leave `backUrl` unset — the trace ID then sits on its own line under the message instead of inline next to the button.

## Extension blocks

The page is self-contained, but a host application can add to it through two named blocks, both empty by default:

| Block      | Position                                                            |
|:-----------|:--------------------------------------------------------------------|
| `head`     | Last thing inside `<head>`, right after the stylesheet `<link>`      |
| `body_end` | Last thing inside `<body>`, immediately before `</body>`            |

```twig
{# templates/bundles/TwigBundle/Exception/error.html.twig #}
<twig:Enabel:Ux:ErrorPage :statusCode="status_code" :title="status_text" message="…">
    <twig:block name="head">
        <link rel="stylesheet" href="{{ asset('feedback/widget.css') }}">
        <script type="module" src="{{ asset('feedback/widget.js') }}"></script>
    </twig:block>
    <twig:block name="body_end">
        <div id="feedback-widget" data-status="{{ status_code }}"></div>
    </twig:block>
</twig:Enabel:Ux:ErrorPage>
```

The same with the `component` syntax:

```twig
{% component 'Enabel:Ux:ErrorPage' with {
    statusCode: status_code,
    title: status_text,
    message: '…',
} %}
    {% block head %}…{% endblock %}
    {% block body_end %}…{% endblock %}
{% endcomponent %}
```

Blocks are rendered in the context of the calling template: its variables (`status_code`, `app`, …) are available and the output is inserted as written, so escaping is up to you. Any other content placed in the tag body, outside of these two blocks, is ignored. A page that fills no block renders exactly as before. A filled block is inserted as is, without added indentation or line break.

The `component()` function cannot carry blocks: use the `<twig:…>` tag or `{% component %}`.

> [!WARNING]
> This page deliberately does not depend on the application's asset pipeline, so that it still renders when that pipeline is broken. Whatever you put in these blocks must not be able to break it: nothing that can throw at render time, and a small dedicated entrypoint rather than the application's main one.
>
> In particular `{{ importmap('some-entrypoint') }}` **throws** when the entrypoint is not declared in `importmap.php`, and also when any entry of `importmap.php` points to a file missing on disk (in debug, and in production unless `asset-map:compile` was run). Twig has no `try`, so on an error page prefer plain tags built with `asset()`, which does not throw with AssetMapper (an unknown path is returned as is, the browser then just gets a 404 for the widget). If the application uses a strict JSON manifest for Symfony Asset instead, a missing manifest entry does raise an exception, so check how `asset()` is configured:
>
> ```twig
> <link rel="stylesheet" href="{{ asset('feedback/widget.css') }}">
> <script type="module" src="{{ asset('feedback/widget.js') }}"></script>
> ```
>
> This requires a self-contained widget (no bare `import 'package'`, which would need an import map).

## Why a full-page component?

Symfony renders TwigBundle exception templates in a context where the regular `base.html.twig` cannot be trusted (the failing request might be the one that broke the asset pipeline). For this reason the component does not extend `base.html.twig` and only loads a single stylesheet via `asset()`.

If you want to ship your own CSS for the error page, override the `stylesheet` parameter or override the template entirely with the standard bundle override mechanism (see the main [documentation](../index.md#how-to-override-templates)).
