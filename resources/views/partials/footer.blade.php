@php($navServices = \App\Support\Nav::services())
<footer class="site-footer">
    <div class="container-site">
        <div class="footer-cta">
            <div>
                <p class="footer-cta__title">Let's make your brand <span>unmistakable.</span></p>
                <p class="footer-cta__text">Start with the logo maker, or brief one of our designers.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary btn-lg" href="{{ route('logo-maker.start') }}">Start Designing <x-icon name="arrow-right" class="icon-arrow" /></a>
                <button class="btn btn-outline-light btn-lg text-white" type="button" data-bs-toggle="modal" data-bs-target="#leadModal" data-lead-type="discuss" data-title="Discuss your project">Talk to a designer</button>
            </div>
        </div>

        <div class="footer-grid">
            <div class="footer-brand">
                @include('partials.brand-mark')
                <p>{{ $brand['tagline'] }}. Create a logo online in minutes, or work with a professional designer on a custom brand.</p>
                @php($socials = \App\Support\Brand::socials())
                @if ($socials)
                    <div class="social-links">
                        @foreach ($socials as $net => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $net === 'x' ? 'X' : ucfirst($net) }}"><x-icon :name="$net === 'x' ? 'x-social' : $net" /></a>
                        @endforeach
                    </div>
                @endif
            </div>
            <nav aria-label="Services">
                <h2>Services</h2>
                <ul>
                    @foreach ($navServices->take(7) as $s)
                        <li><a href="{{ $s->url() }}">{{ $s->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <nav aria-label="Company">
                <h2>Company</h2>
                <ul>
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('how-it-works') }}">How it works</a></li>
                    <li><a href="{{ route('portfolio.index') }}">Portfolio</a></li>
                    <li><a href="{{ route('pricing') }}">Pricing</a></li>
                    <li><a href="{{ route('logo-types') }}">Logo types</a></li>
                    <li><a href="{{ route('reviews') }}">Reviews</a></li>
                    <li><a href="{{ route('designers.index') }}">Join our design team</a></li>
                </ul>
            </nav>
            <div>
                <h2>Contact</h2>
                <ul class="footer-contact">
                    <li><x-icon name="mail" /><a href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a></li>
                    @if ($brand['phone'] ?? null)<li><x-icon name="phone" /><a href="{{ \App\Support\Brand::phoneHref() }}">{{ $brand['phone'] }}</a></li>@endif
                    @if ($brand['address'] ?? null)<li><x-icon name="map-pin" /><span>{{ $brand['address'] }}</span></li>@endif
                    <li><x-icon name="clock" /><span>{{ $brand['hours'] }}</span></li>
                    <li><x-icon name="chat" /><span><a href="{{ route('contact') }}">Contact form</a> · <a href="{{ route('faqs') }}">FAQs</a></span></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>{{ $brand['copyright'] ?: '© '.date('Y').' '.$brand['name'].'. All rights reserved.' }}</span>
            <ul>
                <li><a href="{{ route('legal.privacy-policy') }}">Privacy Policy</a></li>
                <li><a href="{{ route('legal.terms-and-conditions') }}">Terms &amp; Conditions</a></li>
                <li><a href="{{ route('legal.cancellation-policy') }}">Cancellation Policy</a></li>
                <li><a href="{{ route('legal.refund-policy') }}">Refund Policy</a></li>
                <li><a href="{{ route('sitemap') }}">Sitemap</a></li>
            </ul>
        </div>
    </div>
</footer>
