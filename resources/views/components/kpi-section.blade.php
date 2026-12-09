{{-- KPI Section Component --}}
<section class="section-padding-lg" style="background-color: var(--dn-card-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Impact by Numbers</h2>
            <p class="section-subtitle">Proven results that speak for themselves</p>
        </div>

        <div class="row g-4">
            @forelse($kpis ?? \App\Models\KpiSection::all() as $kpi)
                <div class="col-lg-3 col-md-6">
                    <div class="text-center card-luxury">
                        {{-- Icon --}}
                        <div style="font-size: 2.5rem; color: var(--dn-gold); margin-bottom: 1rem;">
                            @if($kpi->shouldShowOnLanding())
                                {!! $kpi->getIconHtml() !!}
                            @else
                                <i class="fas fa-chart-bar"></i>
                            @endif
                        </div>

                        {{-- Number --}}
                        <div style="font-size: 2.5rem; color: var(--dn-gold); font-weight: 700; font-family: 'Playfair Display'; margin-bottom: 0.5rem;">
                            {{ $kpi->count }}
                        </div>

                        {{-- Label --}}
                        <h5 style="color: var(--dn-text); font-size: 1.1rem; margin: 0;">
                            {{ $kpi->title }}
                        </h5>

                        {{-- Description --}}
                        @if($kpi->description)
                            <p style="color: var(--dn-text-muted); font-size: 0.9rem; margin-top: 0.5rem; margin-bottom: 0;">
                                {{ $kpi->description }}
                            </p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info" style="background-color: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.3); color: var(--dn-text);">
                        <i class="fas fa-info-circle me-2"></i>KPI data not configured yet.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<style>
    @media (max-width: 768px) {
        .section-title {
            font-size: 1.75rem;
        }
    }
</style>
