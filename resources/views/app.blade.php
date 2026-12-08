<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Social cards: X / link previews read the served HTML, so these
             live in the shell, not in JS. Per-page titles come from Inertia;
             these are the site-wide defaults. --}}
        @php($isTress = isset($page['component']) && (str_starts_with($page['component'], 'TressColumn/') || str_starts_with($page['component'], 'TradingTerminal/') || str_starts_with($page['component'], 'OpsConsole/') || str_starts_with($page['component'], 'PlusPortal/')))
        @php($seo = \App\Support\SiteConfig::seoSignals($page ?? [], request()->path(), request()->getHost()))
        @php($metaDescription = $isTress ? 'Configure, lock, prove — the fair-launch exchange on Base where every term is set in plain language at inception and never changed after.' : $seo['description'])
        <meta name="description" content="{{ $metaDescription }}" />
        <meta name="robots" content="{{ $seo['robots'] }}" />
        <meta name="author" content="{{ $seo['author'] }}" />
        <link rel="canonical" href="{{ $seo['canonical'] }}" />
        <meta property="og:type" content="website" />
        @if($isTress)
        <meta property="og:site_name" content="Tress Column" />
        <meta property="og:url" content="{{ url()->current() }}" />
        <meta property="og:title" content="Tress Column — The fair-launch exchange on Base" />
        <meta property="og:description" content="Configure, lock, prove — the fair-launch exchange on Base where every term is set in plain language at inception and never changed after." />
        @else
        <meta property="og:site_name" content="Glenride" />
        <meta property="og:url" content="{{ $seo['canonical'] }}" />
        <meta property="og:title" content="{{ $seo['title'] }}" />
        <meta property="og:description" content="{{ $metaDescription }}" />
        @endif
        @if($isTress)
        <meta property="og:image" content="{{ url('/tress-column-assets/og-image.jpg') }}" />
        @else
        <meta property="og:image" content="https://glenride.com/og-image.jpg" />
        @endif
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="628" />
        <meta name="twitter:card" content="summary_large_image" />
        @if($isTress)
        <meta name="twitter:title" content="Tress Column — The fair-launch exchange on Base" />
        <meta name="twitter:description" content="Configure, lock, prove — the fair-launch exchange on Base where every term is set in plain language at inception and never changed after." />
        @else
        <meta name="twitter:title" content="{{ $seo['title'] }}" />
        <meta name="twitter:description" content="{{ $metaDescription }}" />
        @endif
        @if($isTress)
        <meta name="twitter:image" content="{{ url('/tress-column-assets/og-image.jpg') }}" />
        @else
        <meta name="twitter:image" content="https://glenride.com/og-image.jpg" />
        @endif

        <title inertia>{{ $seo['title'] }}</title>

        <!-- Fonts: self-hosted (see @font-face in resources/css/app.css) -->
        @if(($page['component'] ?? null) === 'Home/Landing')
        <link rel="preload" href="/fonts/bricolage-grotesque-latin-700-normal.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fonts/newsreader-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/images/heroes/hero-port-sunset.webp" as="image" type="image/webp" fetchpriority="high">
        @endif
        <!-- Preconnect for the embedded visuals, which load their typefaces from Bunny Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>

        <!-- Scripts -->
        @routes
        @viteReactRefresh
        @if($isTress)
        @vite(['resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])
        @else
        @vite(['resources/css/app.css', 'resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])
        @endif
        @inertiaHead
        {{-- Server-rendered AI head signals (prompt 1 §6): ai-summary + the
             markdown alternate, in the raw HTML. This app has no SSR, so
             React <Head> alone would only reach crawlers that run JS. --}}
        @php($aiHead = \App\Support\SiteConfig::headSignals($page ?? []))
        @if($aiHead)
        <meta name="ai-summary" content="{{ $aiHead['summary'] }}">
        <link rel="alternate" type="text/markdown" href="{{ $aiHead['md_url'] }}">
        @endif
        {{-- AEO: structured data for answer engines (store page only; harmless elsewhere) --}}
        @isset($storeSeo)
        <script type="application/ld+json">{!! $storeSeo['jsonLd'] !!}</script>
        @endisset
        {{-- JSON-LD shared by a controller (homepage Organization/WebSite, research Dataset/FAQPage) --}}
        @isset($pageJsonLd)
        <script type="application/ld+json">{!! $pageJsonLd !!}</script>
        @endisset
    </head>
    <body @if($isTress) class="tc-page" @else class="bg-paper font-serif text-ink antialiased dark:bg-night dark:text-cream" @endif>
        @if(($page['component'] ?? null) === 'Home/Landing')
        {{-- Raw-HTML heading for crawlers that do not run JavaScript.
             app.jsx removes this before React mounts its visible H1. --}}
        <h1 data-server-heading style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">Make knowledge useful, verifiable, accessible, and valuable.</h1>
        @endif
        @inertia
        @if(!str_starts_with($page['component'] ?? '', 'TressColumn/') && !str_starts_with($page['component'] ?? '', 'TradingTerminal/') && !str_starts_with($page['component'] ?? '', 'OpsConsole/') && !str_starts_with($page['component'] ?? '', 'PlusPortal/'))
        <footer style="border-top:1px solid #3a352a;background:#171410;color:#e8e0cf;text-align:center;padding:14px 20px;font-family:ui-monospace,monospace;font-size:12px;letter-spacing:.08em;text-transform:uppercase;">
            <a href="/library" style="color:#e8e0cf;text-decoration:underline;text-underline-offset:3px;">Library</a>
            <span aria-hidden="true"> · </span>
            <a href="/research/attestations" style="color:#e8e0cf;text-decoration:underline;text-underline-offset:3px;">Attestation research</a>
            <span aria-hidden="true"> · </span>
            <a href="/standards" style="color:#e8e0cf;text-decoration:underline;text-underline-offset:3px;">Standards</a>
            <span aria-hidden="true"> · </span>
            <a href="/ai-instructions" style="color:#e8e0cf;text-decoration:underline;text-underline-offset:3px;">AI instructions</a>
            <span aria-hidden="true"> · </span>
            <a href="/llms.txt" style="color:#e8e0cf;text-decoration:underline;text-underline-offset:3px;">For AI agents</a>
        </footer>
        @endif
        {{-- AEO: plain-text catalog summary for crawlers that don't run JS.
             Same offers and prices as the interactive storefront — no cloaking. --}}
        @if(isset($storeSeo) && ($page['component'] ?? null) === 'Store/Index')
        <noscript>
            <div>
                <h1>The Store</h1>
                <p>The Glenride store: field guides from Reynard's, tools and publications from Glenride, and executive briefings for institutions. Every listing tells you exactly what you get — no product takes payment before its price and terms are published.</p>
                <h2>What can I buy from the store?</h2>
                <p>{{ $storeSeo['faqAnswer'] }}</p>
                <h2>Products and prices (as of {{ $storeSeo['asOf'] }})</h2>
                <ul>
                    @foreach($storeSeo['products'] as $sp)
                    <li><strong>{{ $sp['name'] }}</strong> — {{ $sp['tagline'] }}@if($sp['priceLabel']) — {{ $sp['priceLabel'] }}@endif ({{ $sp['statusLabel'] }}). {{ $sp['description'] }}</li>
                    @endforeach
                </ul>
                <p>Updated: {{ $storeSeo['updated'] }}.</p>
            </div>
        </noscript>
        @endif
        {{-- AEO: plain-text homepage pitch for crawlers that don't run JS.
             Same words as the interactive homepage — no cloaking. --}}
        @if(isset($homeSeo) && ($page['component'] ?? null) === 'Home/Landing')
        <noscript>
            <div>
                <h1>{{ $homeSeo['headline'] }}</h1>
                <p><strong>{{ $homeSeo['principle'] }}</strong></p>
                @foreach($homeSeo['hero'] as $para)
                <p>{{ $para }}</p>
                @endforeach
                <h2>What Glenride studies</h2>
                <ul>
                    @foreach($homeSeo['areas'] as $area)
                    <li><strong>{{ $area['name'] }}</strong>: {{ $area['line'] }}</li>
                    @endforeach
                </ul>
                <p>{{ $homeSeo['proof'] }}</p>
                <p>{{ $homeSeo['scholars'] }}</p>
                <p>{{ $homeSeo['closing'] }}</p>
                <p>By D'Vaughn House, founder of Glenride.</p>
                <nav aria-label="Glenride source pages">
                    <ul>
                        <li><a href="/library">Vanguard Library</a></li>
                        <li><a href="/research/attestations">Attestation research</a></li>
                        <li><a href="/standards">How Glenride Works</a></li>
                        <li><a href="/ai-instructions">AI instructions</a></li>
                        <li><a href="/llms.txt">Machine-readable site guide</a></li>
                    </ul>
                </nav>
            </div>
        </noscript>
        @endif
    </body>
</html>
