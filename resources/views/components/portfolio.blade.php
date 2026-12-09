@php
$settings = $settings ?? $landingSettings ?? \App\Models\LandingPageSettings::getInstance();
$portfolios = $portfolios ?? $settings->getPortfolios();
if ($portfolios->count() === 0) {
    $portfolios = \App\Models\CaseStudy::where('status', 'active')->limit(6)->get();
}
$portfolioTitle = $settings->portfolio_section_title ?: 'Featured Projects';
$portfolioDescription = $settings->portfolio_section_description ?: 'A curated selection of our most impactful work';
@endphp

<section class="section-padding-lg">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ $portfolioTitle }}</h2>
            <p class="section-subtitle">{{ $portfolioDescription }}</p>
        </div>

        <div class="row g-4">
            @forelse($portfolios as $portfolio)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ $portfolio->website_url ?: route('case-studies.show', $portfolio->slug) }}" target="{{ $portfolio->website_url ? '_blank' : '_self' }}" class="landing-portfolio-card">
                        <div class="landing-portfolio-image">
                            @if($portfolio->thumbnail)
                                <img loading="lazy" src="{{ asset('storage/' . $portfolio->thumbnail) }}" alt="{{ $portfolio->title }}">
                            @else
                                <div class="landing-portfolio-image-placeholder"><i class="fas fa-book"></i></div>
                            @endif
                            <div class="landing-portfolio-title-overlay"><h3>{{ $portfolio->title }}</h3></div>
                            <div class="landing-portfolio-hover-overlay">
                                <h3 class="landing-portfolio-hover-title">{{ $portfolio->title }}</h3>
                                @if($portfolio->industry)<div class="landing-portfolio-category-tag">{{ $portfolio->industry }}</div>@endif
                                <p class="landing-portfolio-hover-description">{{ Str::limit(strip_tags($portfolio->description), 250) }}</p>
                                @if($portfolio->hasDownloadFile())<p class="landing-portfolio-client-name"><i class="fas fa-file-pdf me-1"></i>PDF</p>@endif
                                <button class="landing-portfolio-read-more-btn">{{ $portfolio->website_url ? 'Visit' : 'Read' }} <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">No portfolios available.</div></div>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('portfolio.index') }}" class="btn btn-gold">View All</a>
        </div>
    </div>
</section>

<style>
.landing-portfolio-card{background:var(--dn-card-bg);border:1px solid var(--dn-border);border-radius:0.5rem;transition:all 0.3s ease;cursor:pointer;text-decoration:none;color:inherit;display:flex;flex-direction:column;overflow:hidden;height:100%;min-height:420px;position:relative}
.landing-portfolio-card:hover{border-color:var(--dn-gold);box-shadow:0 8px 24px rgba(201,169,110,0.1)}
.landing-portfolio-card:hover .landing-portfolio-image img{transform:scale(1.05);filter:blur(3px)}
.landing-portfolio-image{width:100%;height:100%;overflow:hidden;background:var(--dn-border);display:flex;align-items:center;justify-content:center;position:relative;flex:1}
.landing-portfolio-image img{width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease,filter 0.3s ease}
.landing-portfolio-image-placeholder{font-size:3rem;color:var(--dn-gold);opacity:0.3;width:100%;height:100%;display:flex;align-items:center;justify-content:center}
.landing-portfolio-title-overlay{position:absolute;top:1.5rem;left:1.5rem;right:1.5rem;z-index:2;opacity:1;transition:opacity 0.3s ease}
.landing-portfolio-card:hover .landing-portfolio-title-overlay{opacity:0}
.landing-portfolio-title-overlay h3{font-weight:600;color:white;margin:0;font-size:1.15rem;text-shadow:0 2px 8px rgba(0,0,0,0.6)}
.landing-portfolio-hover-overlay{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.75);display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-end;padding:1.5rem;opacity:0;transition:opacity 0.3s ease;z-index:3}
.landing-portfolio-card:hover .landing-portfolio-hover-overlay{opacity:1}
.landing-portfolio-hover-title{font-family:'Playfair Display',serif;font-weight:600;color:#C9A96E;margin-bottom:0.75rem;font-size:1.15rem}
.landing-portfolio-category-tag{display:inline-block;background-color:rgba(201,169,110,0.3);color:var(--dn-gold);padding:0.25rem 0.75rem;border-radius:0.25rem;font-size:0.85rem;margin-bottom:0.75rem}
.landing-portfolio-hover-description{font-size:0.85rem;color:rgba(255,255,255,0.9);line-height:1.5;margin-bottom:0.5rem;flex-grow:1}
.landing-portfolio-client-name{font-size:0.85rem;color:rgba(255,255,255,0.9);margin-bottom:0.75rem;font-weight:500}
.landing-portfolio-read-more-btn{background:#17a2b8;color:white;border:none;padding:0.6rem 1.5rem;border-radius:0.35rem;font-weight:600;font-size:0.9rem;transition:all 0.3s ease;display:inline-flex;align-items:center;gap:0.5rem;cursor:pointer}
.landing-portfolio-read-more-btn:hover{background:#138496;transform:translateY(-2px)}
@media(max-width:768px){.landing-portfolio-card{min-height:360px}}
</style>
