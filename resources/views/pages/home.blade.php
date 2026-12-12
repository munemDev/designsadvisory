@extends('layouts.app')

@push('head')
    <link rel="preload" href="{{ asset('assets/images/site/hero/story-loop-poster.webp') }}" as="image" type="image/webp" fetchpriority="high">
    {{-- Only the logo showcase further down needs these fonts, so they must not block the first paint. --}}
    <link rel="stylesheet" href="{{ route('logo-maker.fonts') }}" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="{{ route('logo-maker.fonts') }}"></noscript>
@endpush

@php $img = fn (string $p) => asset('assets/images/site/'.$p); @endphp
{{-- Smaller copies (-480, -800) sit next to the original .webp --}}
@php $srcset = fn (string $p, int $full) => $img($p.'-480.webp').' 480w, '.$img($p.'-800.webp').' 800w, '.$img($p.'.webp').' '.$full.'w'; @endphp
@php $pf = fn (string $p) => asset('assets/images/portfolio/work/'.$p.'.webp'); @endphp

@section('content')
{{-- 01 · Hero --}}
<section class="hero hz">
    <div class="hz__panel">
        <video class="hz__video" muted loop playsinline preload="none" poster="{{ $img('hero/story-loop-poster.webp') }}" aria-hidden="true" tabindex="-1" data-hz-video>
            <source data-src="{{ $img('hero/story-loop-540.mp4') }}" type="video/mp4" media="(max-width: 900px)">
            <source data-src="{{ $img('hero/story-loop.mp4') }}" type="video/mp4">
        </video>
        <div class="hz__bg" aria-hidden="true"></div>
        <div class="container-site hz__copy">
            <div class="hz__box">
                <h1 class="hz__title">
                    <span class="line"><span>Your brand starts with</span></span>
                    <span class="line"><span>a <em>remarkable</em> logo.</span></span>
                </h1>
                <p class="hero__lead">Type your business name, answer a few quick questions and our designers get started.</p>
                <form class="hero__form hz__form" method="GET" action="{{ route('quick-brief') }}" aria-label="Start your logo brief" data-hero-brief>
                    <input type="hidden" name="stage" value="">
                    <label for="hero-name" class="visually-hidden">Business name</label>
                    <span class="hz__field"><x-icon name="pen" /><input id="hero-name" name="name" type="text" maxlength="60" placeholder="Enter your business name" autocomplete="organization" required></span>
                    <button class="hz__go" type="submit">Design</button>
                </form>
                <div class="modal fade stage-modal" id="stageModal" tabindex="-1" aria-labelledby="stageModalTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <button type="button" class="btn-close stage-modal__close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <p class="eyebrow mb-1">One quick question</p>
                            <h2 class="stage-modal__title" id="stageModalTitle">Is <span data-stage-name>your business</span> new or already running?</h2>
                            <div class="stage-modal__opts">
                                <button type="button" class="stage-opt" data-stage="new"><x-icon name="sparkle" /><b>New business</b><small>Just starting out, no logo yet</small></button>
                                <button type="button" class="stage-opt" data-stage="existing"><x-icon name="refresh" /><b>Existing business</b><small>Already trading, want a new or refreshed logo</small></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero__alt hz__alt">
                    <a href="{{ route('logo-maker.start') }}">Prefer to do it yourself? <strong>Try the logo maker</strong> <x-icon name="arrow-right" /></a>
                </div>
            </div>
        </div>
        @php
            $heroLogos = ['american-grappler' => 'American Grappler', 'lifechangers' => 'LifeChangers Coaching Services', 'wilshire-realty' => 'Wilshire Realty Group', 'competent-caregiving' => 'Competent Caregiving', 'mid-atlantic' => 'Mid Atlantic Social Media & Marketing', 'premier-security' => 'Premier Security & Protection'];
        @endphp
        <div class="container-site hz__logos" aria-label="Logos designed by our team">
            @foreach ($heroLogos as $file => $name)
                <span class="hz__logo"><img src="{{ $img('hero/clients/'.$file.'.png') }}" alt="{{ $name }} logo" width="142" height="97"></span>
            @endforeach
        </div>
    </div>
</section>

{{-- 02 · Three entry points --}}
<section class="sx sx--tight" aria-label="Ways to get started">
    <div class="container-site">
        <div class="entry-grid" data-stagger>
            @foreach ([
                ['entry/logo-types', 'Logo types', 'Choose the right logo type', 'Wordmark, lettermark, emblem or abstract? See which style suits your business.', 'Discover logo types', route('logo-types')],
                ['entry/designers', 'For designers', 'Are you a designer?', 'Join our team and work on real client briefs across dozens of industries.', 'Apply to join', route('designers.index')],
                ['entry/logo-maker', 'Online logo maker', 'Design a logo in minutes', 'Editable concepts built around your business name — not stock thumbnails.', 'Open the logo maker', route('logo-maker.start')],
            ] as [$src, $label, $title, $text, $cta, $href])
                <a class="entry" href="{{ $href }}">
                    <span class="entry__media"><img src="{{ $img($src.'.webp') }}" srcset="{{ $srcset($src, 1200) }}" sizes="(max-width: 767px) 92vw, 420px" alt="" loading="lazy" width="1200" height="800"></span>
                    <span class="entry__body">
                        <span class="entry__label">{{ $label }}</span>
                        <span class="entry__title">{{ $title }}</span>
                        <span class="entry__text">{{ $text }}</span>
                        <span class="entry__cta">{{ $cta }} <x-icon name="arrow-right" /></span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 03 · About us / How it works --}}
<section class="sx" aria-labelledby="about-title">
    <div class="container-site about-x">
        <div class="about-x__copy reveal">
            <p class="kicker">About {{ $brand['name'] }}</p>
            <h2 id="about-title" class="sx__title">A design studio with a self-serve front door.</h2>
            <div class="seg-tabs" role="tablist" aria-label="About us and how it works">
                <button class="active" id="tab-about-btn" data-bs-toggle="tab" data-bs-target="#tab-about" type="button" role="tab" aria-controls="tab-about" aria-selected="true">About us</button>
                <button id="tab-how-btn" data-bs-toggle="tab" data-bs-target="#tab-how" type="button" role="tab" aria-controls="tab-how" aria-selected="false">How it works</button>
            </div>
            <div class="tab-content about-x__panes">
                <div class="tab-pane fade show active" id="tab-about" role="tabpanel" aria-labelledby="tab-about-btn" tabindex="0">
                    <p class="sx__lead">Some businesses need a strong logo today. Others need a designer to think it through with them. We built both into one place.</p>
                    <p>Our logo maker builds editable concepts around your real business name, fonts and colours, so you see your own logo from the first screen. When you want a human touch, our custom design service starts with a written brief, so designers begin with the right information — then we extend your logo into stationery, social media, websites and animation.</p>
                    <a class="btn btn-outline-ink" href="{{ route('about') }}">More about us <x-icon name="arrow-right" class="icon-arrow" /></a>
                </div>
                <div class="tab-pane fade" id="tab-how" role="tabpanel" aria-labelledby="tab-how-btn" tabindex="0">
                    <ol class="steps-x">
                        <li><strong>Enter your business name</strong><span>Add a slogan and industry if you have them.</span></li>
                        <li><strong>Pick a direction</strong><span>Styles, icons, colours and typography.</span></li>
                        <li><strong>Customise a concept</strong><span>Fine-tune it, then preview it on real-world mockups.</span></li>
                        <li><strong>Choose a package</strong><span>Download your files, or let a designer refine it.</span></li>
                    </ol>
                    <a class="btn btn-outline-ink" href="{{ route('how-it-works') }}">See the full process <x-icon name="arrow-right" class="icon-arrow" /></a>
                </div>
            </div>
        </div>
        <div class="about-x__art reveal" aria-hidden="true">
            <figure class="about-x__a"><img src="{{ $img('about/collage-stationery.webp') }}" srcset="{{ $srcset('about/collage-stationery', 1400) }}" sizes="(max-width: 1023px) 72vw, 480px" alt="" loading="lazy" width="1400" height="1400"></figure>
            <figure class="about-x__b"><img src="{{ $img('about/collage-bag.webp') }}" srcset="{{ $srcset('about/collage-bag', 1000) }}" sizes="(max-width: 1023px) 38vw, 250px" alt="" loading="lazy" width="1000" height="1000"></figure>
            <figure class="about-x__c"><img src="{{ $img('about/collage-badge.webp') }}" srcset="{{ $srcset('about/collage-badge', 1000) }}" sizes="(max-width: 1023px) 41vw, 280px" alt="" loading="lazy" width="1000" height="1000"></figure>
        </div>
    </div>
</section>

{{-- 04 · Why us --}}
<section class="sx sx--soft why-v" aria-labelledby="why-title">
    <div class="container-site why-v__grid">
        <div class="why-v__intro reveal">
            <p class="kicker">Why choose us</p>
            <h2 id="why-title" class="sx__title">Design that is considered, not churned out.</h2>
            <p class="why-v__lead">One team for your logo and everything that follows it, with clear packages and real people to talk to.</p>
            <div class="why-v__cta">
                <a class="btn btn-primary btn-lg" href="{{ route('pricing') }}">See packages <x-icon name="arrow-right" class="icon-arrow" /></a>
                <a class="why-v__link" href="{{ route('contact') }}">Talk to our team <x-icon name="arrow-right" /></a>
            </div>
        </div>
        <ol class="why-v__list" data-stagger>
            @foreach ([
                ['layers', 'One stop for your brand', 'Logo, stationery, social media, website and animation, designed to work together by one team.'],
                ['sparkle', 'Unique & original designs', 'Custom packages are drawn from scratch around your brief. Never resold templates.'],
                ['clock', 'Clear turnaround times', 'Every package states its delivery time and revision allowance before you order.'],
                ['palette', 'A wide range of styles', 'From quiet wordmarks to bold emblems and mascots, across dozens of industries.'],
                ['chat', 'Real people to help', 'Questions about a package, brief or the editor? A real member of our team replies.'],
                ['users', 'Dedicated design team', 'Custom projects are handled by our designers with a single point of contact.'],
            ] as $i => [$icon, $title, $text])
                <li class="why-v__item">
                    <span class="why-v__icon"><x-icon :name="$icon" /></span>
                    <span class="why-v__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 05 · Start now --}}
<section class="sx sx--tight" aria-labelledby="start-title">
    <div class="container-site">
        <div class="start-x reveal">
            <div class="start-x__copy">
                <p class="kicker kicker--light">Start now</p>
                <h2 id="start-title">Try our online logo maker and custom design services today.</h2>
                <p>Get logo concepts for your business name in seconds — no account needed to start.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-light btn-lg" href="{{ route('logo-maker.start') }}">Start Designing <x-icon name="arrow-right" class="icon-arrow" /></a>
                    <a class="btn btn-outline-light btn-lg text-white" href="{{ route('brief.landing') }}">Custom design</a>
                </div>
            </div>
            <div class="start-x__art" aria-hidden="true">
                <img class="start-x__i1" src="{{ $pf('branding/metta-mosaics-mug') }}" alt="" loading="lazy" width="900" height="900">
                <img class="start-x__i2" src="{{ $pf('branding/maria-bella-bottle') }}" alt="" loading="lazy" width="900" height="900">
            </div>
        </div>
    </div>
</section>

{{-- 06 · Logo maker + custom design showcase --}}
<section class="sx" aria-labelledby="maker-title">
    <div class="container-site maker-x">
        <div class="maker-x__art reveal" aria-hidden="true">
            <div class="ui-mock">
                <div class="ui-mock__bar"><i></i><i></i><i></i><span>Logo editor</span><b>Saved</b></div>
                <div class="ui-mock__body">
                    <aside class="ui-mock__side">
                        <span class="ui-mock__tab is-on"><x-icon name="type" /> Text</span>
                        <span class="ui-mock__tab"><x-icon name="shapes" /> Symbol</span>
                        <span class="ui-mock__tab"><x-icon name="palette" /> Colours</span>
                        <span class="ui-mock__tab"><x-icon name="layout" /> Layout</span>
                        <span class="ui-mock__label">Font</span>
                        <span class="ui-mock__select">Space Grotesk</span>
                        <span class="ui-mock__label">Colour palette</span>
                        <span class="ui-mock__sw"><i style="--c:#101820"></i><i style="--c:#00C896"></i><i style="--c:#0B8F6E"></i><i style="--c:#F5B700"></i><i style="--c:#E5404F"></i></span>
                        <span class="ui-mock__label">Size</span>
                        <span class="ui-mock__range"><i></i></span>
                    </aside>
                    <div class="ui-mock__canvas">{!! $showcase->logo('hero-b', 1) !!}</div>
                </div>
            </div>
            <figure class="maker-x__float maker-x__float--1"><img src="{{ $img('maker/cards.webp') }}" alt="" loading="lazy" width="900" height="675"></figure>
            <figure class="maker-x__float maker-x__float--2"><img src="{{ $img('maker/sign.webp') }}" srcset="{{ $srcset('maker/sign', 900) }}" sizes="(max-width: 1023px) 30vw, 200px" alt="" loading="lazy" width="900" height="675"></figure>
        </div>
        <div class="maker-x__copy reveal">
            <p class="kicker">Logo maker &amp; custom design</p>
            <h2 id="maker-title" class="sx__title">From a logo to a complete brand identity.</h2>
            <p class="sx__lead">Explore directions for your business name, refine one in the editor and see it on real-world mockups before you choose a package.</p>
            <ul class="feat-list">
                <li><span><x-icon name="grid" /></span><div><strong>Concepts for your name</strong>Browse, filter and favourite concepts generated for you.</div></li>
                <li><span><x-icon name="palette" /></span><div><strong>A real editor</strong>Change fonts, colours, symbols and layout with undo and autosave.</div></li>
                <li><span><x-icon name="eye" /></span><div><strong>Mockup previews</strong>Business cards, signage, websites, packaging and more.</div></li>
                <li><span><x-icon name="users" /></span><div><strong>Designers on hand</strong>Hand your concept to a designer, or start a custom brief.</div></li>
            </ul>
            <a class="btn btn-primary btn-lg" href="{{ route('logo-maker.start') }}">Start Now <x-icon name="arrow-right" class="icon-arrow" /></a>
        </div>
    </div>
</section>

{{-- 06b · Portfolio — real work, each image in its own proportions --}}
@if ($featured->isNotEmpty())
@php
    $dims = function ($item) {
        $file = public_path($item->image_path);
        $size = is_file($file) && ! str_ends_with($file, '.svg') ? @getimagesize($file) : false;
        return $size ? [$size[0], $size[1]] : [800, 600];
    };
    $workGroups = $featured->groupBy(fn ($i) => $i->category?->slug);
    // Mix tall and wide pieces so the "All work" masonry has rhythm.
    $mixed = $workGroups->map(function ($g) use ($dims) {
        [$tall, $wide] = $g->partition(fn ($i) => ($d = $dims($i)) && $d[1] > $d[0]);
        return $wide->values()->zip($tall->values())->flatten(1)->filter()->values();
    });
    $inAll = collect(range(0, 3))->flatMap(fn ($n) => $mixed->map(fn ($g) => $g->get($n))->values())->filter()->pluck('id')->flip();
    $workOrder = $featured->sortBy(fn ($i) => $inAll->has($i->id) ? $inAll[$i->id] : 1000 + $i->id)->values();
@endphp
<section class="sx sx--soft" aria-labelledby="work-title" data-work>
    <div class="container-site">
        <div class="work-x__head">
            <div>
                <p class="kicker">Portfolio</p>
                <h2 id="work-title" class="sx__title">Work we've delivered for real brands.</h2>
            </div>
            <div class="work-x__cats" role="group" aria-label="Filter portfolio">
                <button type="button" class="is-on" data-work-filter="all" aria-pressed="true">All work</button>
                @foreach ($portfolioCategories->whereIn('slug', $workGroups->keys()) as $c)
                    <button type="button" data-work-filter="{{ $c->slug }}" aria-pressed="false">{{ $c->name }}</button>
                @endforeach
            </div>
        </div>
        <div class="work-m" data-work-grid>
            @foreach ($workOrder as $item)
                @php [$w, $h] = $dims($item); $full = $item->gallery[0] ?? null; @endphp
                <a class="wm-card @if($h > $w) wm-card--tall @endif" href="{{ route('portfolio.show', $item) }}"
                   data-cat="{{ $item->category?->slug }}" @if($inAll->has($item->id)) data-all @else hidden @endif
                   data-lightbox data-type="{{ $full ? 'page' : 'image' }}" data-src="{{ asset($full ?: $item->image_path) }}"
                   data-title="{{ $item->title }}" data-href="{{ route('portfolio.show', $item) }}">
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->alt ?: $item->title }}" width="{{ $w }}" height="{{ $h }}" loading="lazy" decoding="async">
                    <span class="wm-card__info">
                        <span><small>{{ $item->category?->name }}</small><strong>{{ $item->title }}</strong></span>
                        <span class="wm-card__go" aria-hidden="true"><x-icon name="{{ $full ? 'eye' : 'arrow-right' }}" /></span>
                    </span>
                </a>
            @endforeach
        </div>
        <div class="work-x__foot">
            <p class="small text-muted mb-0" data-work-count>Showing {{ $inAll->count() }} of {{ $featured->count() }} projects</p>
            <a class="btn btn-outline-ink btn-lg" href="{{ route('portfolio.index') }}">View full portfolio <x-icon name="arrow-right" class="icon-arrow" /></a>
        </div>
    </div>
</section>
@endif

{{-- 07 · Video testimonials — only approved assets --}}
@if ($videoTestimonials->isNotEmpty())
<section class="sx sx--soft" aria-labelledby="video-title">
    <div class="container-site">
        <div class="sx__head"><p class="kicker">Video testimonials</p><h2 id="video-title" class="sx__title">Hear it from our clients.</h2></div>
        <div class="video-x">
            @foreach ($videoTestimonials as $v)
                @php $yt = $v->youtubeId(); @endphp
                <button type="button" class="video-x__card" data-lightbox data-type="{{ $yt ? 'youtube' : 'video' }}" data-src="{{ $yt ?: $v->video_url }}" data-title="{{ $v->author_name }}{{ $v->company ? ', '.$v->company : '' }}">
                    @if ($v->poster_path || $yt)<img src="{{ $v->poster_path ? asset($v->poster_path) : 'https://i.ytimg.com/vi/'.$yt.'/hqdefault.jpg' }}" alt="" loading="lazy">@endif
                    <span class="video-x__play"><x-icon name="play" /></span>
                    <span class="video-x__meta"><strong>{{ $v->author_name }}</strong>@if($v->company)<small>{{ $v->company }}</small>@endif</span>
                    <span class="visually-hidden">Play video testimonial</span>
                </button>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 08 · Testimonials — published (and verified in production) only --}}
@if ($reviews->isNotEmpty())
<section class="sx @if($videoTestimonials->isEmpty()) sx--soft @endif" aria-labelledby="reviews-title">
    <div class="container-site">
        <div class="sx__head sx__head--split">
            <div><p class="kicker">Testimonials</p><h2 id="reviews-title" class="sx__title">What clients say.</h2></div>
            <a class="btn btn-outline-ink" href="{{ route('reviews') }}">Read all reviews <x-icon name="arrow-right" class="icon-arrow" /></a>
        </div>
        <div class="rv" data-rv>
            <div class="rv__track" data-rv-track tabindex="0" aria-label="Client reviews">
                @foreach ($reviews as $r)
                    <figure class="rv__card">
                        <div class="rv__top">
                            @if ($r->rating)
                                <div class="rv__stars" role="img" aria-label="{{ $r->rating }} out of 5 stars">@for ($i = 1; $i <= 5; $i++)<svg viewBox="0 0 20 20" class="{{ $i <= $r->rating ? 'on' : '' }}" aria-hidden="true"><path d="M10 1.6l2.6 5.3 5.8.8-4.2 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.6 7.7l5.8-.8z"/></svg>@endfor</div>
                            @endif
                            @if ($r->is_placeholder)<span class="badge-sample">Placeholder</span>@endif
                        </div>
                        <svg class="rv__mark" viewBox="0 0 32 24" aria-hidden="true"><path d="M0 24V14C0 6 4 1.3 12 0l1.4 3.2C9 4.6 7 7.2 6.8 10.6H12V24H0zm18 0V14C18 6 22 1.3 30 0l1.4 3.2C27 4.6 25 7.2 24.8 10.6H30V24H18z"/></svg>
                        <blockquote>{{ $r->quote }}</blockquote>
                        <figcaption>
                            @if ($r->photo_path)
                                <img class="rv__avatar" src="{{ asset($r->photo_path) }}" alt="" width="52" height="52" loading="lazy">
                            @else
                                <span class="rv__avatar rv__avatar--initial" aria-hidden="true">{{ mb_substr($r->author_name, 0, 1) }}</span>
                            @endif
                            <span><strong>{{ $r->author_name }}</strong><small>{{ collect([$r->author_title, $r->company])->filter()->implode(', ') }}@if($r->source && ! $r->is_placeholder) · via {{ $r->source }}@endif</small></span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            <div class="rv__nav">
                <button type="button" class="rv__btn" data-rv-prev aria-label="Previous reviews"><x-icon name="arrow-left" /></button>
                <div class="rv__dots" data-rv-dots aria-hidden="true"></div>
                <button type="button" class="rv__btn" data-rv-next aria-label="Next reviews"><x-icon name="arrow-right" /></button>
            </div>
        </div>
    </div>
</section>
@endif

{{-- 09 · Services — real work, one roof --}}
@php
    $svc = $services->keyBy('slug');
    $work = fn (string $cat, string $slug) => asset("assets/images/portfolio/work/{$cat}/{$slug}.webp");
    $bento = [
        ['logo-design', 'svc-card--hero', $img('svc/logo-design.webp'), null],
        ['branding', 'svc-card--tall svc-card--big', $img('svc/branding.webp'), null],
        ['website-design', 'svc-card--wide svc-card--site', $img('svc/website-design.webp'), null],
        ['business-stationery', '', $img('svc/business-stationery.webp'), null],
        ['social-media-design', '', $img('svc/social-media-design.webp'), null],
    ];
    $shown = collect($bento)->pluck(0);
    $more = $services->reject(fn ($s) => $shown->contains($s->slug));
@endphp
@if ($svc->isNotEmpty())
<section class="sx" aria-labelledby="svc-title">
    <div class="container-site">
        <div class="work-x__head">
            <div>
                <p class="kicker">Services</p>
                <h2 id="svc-title" class="sx__title">Everything your brand needs, under one roof.</h2>
            </div>
            <p class="sx__lead svc-x__lead">From the first logo sketch to a launched website — one team, one consistent identity.</p>
        </div>
        <div class="svc-x" data-stagger>
            @foreach ($bento as [$slug, $mod, $image, $kind])
                @continue(! $svc->has($slug))
                @php $s = $svc[$slug]; @endphp
                <a class="svc-card {{ $mod }} @if($image) svc-card--photo @endif" href="{{ $s->url() }}">
                    @if ($image)
                        <img class="svc-card__img" src="{{ $image }}" alt="" loading="lazy" decoding="async">
                    @elseif ($kind === 'maker')
                        <span class="svc-card__art" aria-hidden="true">{!! $showcase->logo('hero-a') !!}</span>
                    @else
                        <span class="svc-card__icon" aria-hidden="true"><x-icon :name="$s->icon ?: 'sparkle'" /></span>
                    @endif
                    <span class="svc-card__body">
                        <strong>{{ $s->name }}</strong>
                        @if ($s->tagline)<small>{{ $s->tagline }}</small>@endif
                    </span>
                    <span class="svc-card__go" aria-hidden="true"><x-icon name="arrow-right" /></span>
                </a>
            @endforeach
        </div>
        @if ($more->isNotEmpty())
            <div class="svc-x__more">
                <span>Also from our studio</span>
                @foreach ($more as $s)<a href="{{ $s->url() }}">{{ $s->name }} <x-icon name="arrow-right" /></a>@endforeach
            </div>
        @endif
    </div>
</section>
@endif

{{-- 10 · Need help? --}}
<section class="sx sx--soft" id="contact" aria-labelledby="contact-title">
    <div class="container-site help-x">
        <div class="help-x__copy">
            <p class="kicker">Need help?</p>
            <h2 id="contact-title" class="sx__title">Let's talk about your brand.</h2>
            <p class="sx__lead">Questions about packages, a custom project or the logo maker — send us a message and a real person will reply.</p>
            <ul class="help-x__info">
                <li><span><x-icon name="mail" /></span><div><small>Email</small><a href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a></div></li>
                @if ($brand['phone'] ?? null)<li><span><x-icon name="phone" /></span><div><small>Phone</small><a href="{{ \App\Support\Brand::phoneHref() }}">{{ $brand['phone'] }}</a></div></li>@endif
                <li><span><x-icon name="clock" /></span><div><small>Hours</small>{{ $brand['hours'] }}</div></li>
                <li><span><x-icon name="chat" /></span><div><small>Support</small><a href="{{ route('faqs') }}">Browse the FAQs</a></div></li>
            </ul>
            <figure class="help-x__media d-none d-lg-block"><img src="{{ $img('help/contact-desk.webp') }}" alt="" loading="lazy" width="1600" height="1000"></figure>
        </div>
        <div class="help-x__form form-card reveal">
            <h3 class="h4 mb-1">Send us a message</h3>
            <p class="text-muted-2 mb-4">We reply within one working day.</p>
            <x-lead-form type="home" prefix="home-" submit="Send message" />
        </div>
    </div>
</section>
@endsection
