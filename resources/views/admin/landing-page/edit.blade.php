@extends('layouts.admin')

@section('title', 'Landing Page CMS')

@section('breadcrumb')
    <li class="breadcrumb-item active">Landing Page</li>
@endsection

@push('styles')
<style>
    .form-section { margin-bottom: 3rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 700; }
    .toggle-switch { display: inline-flex; align-items: center; gap: 0.75rem; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 0.5rem; text-align: center; background: rgba(201,169,110,0.05); }
    .preview-box img { max-width: 100%; max-height: 300px; }
    .multi-select-box { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 0.75rem; max-height: 300px; overflow-y: auto; padding: 1rem; border: 1px solid rgba(201,169,110,0.3); border-radius: 0.5rem; background: rgba(0,0,0,0.2); }
    .multi-select-item { display: flex; align-items: center; gap: 0.5rem; }
    .faq-item { background: rgba(201,169,110,0.04); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
    .faq-item .btn-remove-faq { float: right; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-home me-2"></i>Landing Page CMS</h1>
        <p class="page-subtitle">Configure all sections of your landing page.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.landing-page.update') }}" enctype="multipart/form-data" class="form-dn">
    @csrf

    {{-- ── Hero Section ───────────────────────────────────────────── --}}
    <div class="form-section">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4><i class="fas fa-rocket me-2"></i>Hero Section</h4>
            <div class="toggle-switch">
                <label class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="show_hero" {{ $settings->show_hero ? 'checked' : '' }}>
                    <span class="form-check-label">Show Section</span>
                </label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Hero Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="hero_title" value="{{ $settings->hero_title }}" placeholder="e.g., Elevate Your Business with DeraNexa" required>
            </div>

            <div class="col-12">
                <label class="form-label">Hero Description <span class="text-danger">*</span></label>
                <textarea class="form-control" name="hero_description" rows="3" placeholder="Compelling description for your hero section...">{{ $settings->hero_description }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Hero Image</label>
                <input type="file" class="form-control" name="hero_image" accept="image/*" onchange="previewImage(this, 'hero-image-preview')">
                <small class="text-muted">Max size: 5MB. Recommended: 1920x1080px</small>
                @if($settings->hero_image)
                <div class="preview-box mt-2">
                    <img id="hero-image-preview" loading="lazy" src="{{ asset('storage/' . $settings->hero_image) }}" alt="Hero Image">
                </div>
                @else
                <div class="preview-box mt-2" id="hero-image-preview">
                    No image selected
                </div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label">Mobile Hero Image</label>
                <input type="file" class="form-control" name="hero_mobile_image" accept="image/*">
                <small class="text-muted">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used.</small>
                @if($settings->hero_mobile_image)
                <div class="preview-box mt-2">
                    <img id="hero-mobile-image-preview" loading="lazy" src="{{ asset('storage/' . $settings->hero_mobile_image) }}" alt="Mobile Hero">
                </div>
                @else
                <div class="preview-box mt-2" id="hero-mobile-image-preview">
                    No image selected
                </div>
                @endif
            </div>

            <div class="col-md-6"></div>

            <div class="col-md-6">
                <label class="form-label">Primary CTA Text</label>
                <input type="text" class="form-control" name="hero_primary_cta_text" value="{{ $settings->hero_primary_cta_text }}" placeholder="e.g., Start Your Project">
                <small class="text-muted">Button link is fixed to Contact Page - Project Request Form</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Secondary CTA Text</label>
                <input type="text" class="form-control" name="hero_secondary_cta_text" value="{{ $settings->hero_secondary_cta_text }}" placeholder="e.g., Explore Our Services">
                <small class="text-muted">Button link is fixed to Services Page</small>
            </div>
        </div>
    </div>

    {{-- ── KPI Section ────────────────────────────────────────────── --}}
    <div class="form-section">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4><i class="fas fa-chart-bar me-2"></i>KPI Section</h4>
            <div class="toggle-switch">
                <label class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="show_kpi" {{ $settings->show_kpi ? 'checked' : '' }}>
                    <span class="form-check-label">Show Section</span>
                </label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Section Title</label>
                <input type="text" class="form-control" name="kpi_section_title" value="{{ $settings->kpi_section_title }}" placeholder="e.g., Our Impact">
            </div>

            <div class="col-md-6"></div>

            <div class="col-12">
                <label class="form-label">Section Description</label>
                <textarea class="form-control" name="kpi_section_description" rows="2" placeholder="Describe your KPIs...">{{ $settings->kpi_section_description }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Select KPIs to Display</label>
                <div class="multi-select-box">
                    @foreach($availableKpis as $kpi)
                    <div class="multi-select-item">
                        <input type="checkbox" id="kpi-{{ $kpi->id }}" name="kpi_ids[]" value="{{ $kpi->id }}" 
                            {{ in_array($kpi->id, $selectedKpis) ? 'checked' : '' }}>
                        <label for="kpi-{{ $kpi->id }}" style="margin: 0;">{{ $kpi->metric_title }}</label>
                    </div>
                    @endforeach
                </div>
                <small class="text-muted d-block mt-2">{{ count($availableKpis) }} KPIs available</small>
            </div>
        </div>
    </div>

    {{-- ── Services Section ──────────────────────────────────────── --}}
    <div class="form-section">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4><i class="fas fa-server me-2"></i>Services Section</h4>
            <div class="toggle-switch">
                <label class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="show_services" {{ $settings->show_services ? 'checked' : '' }}>
                    <span class="form-check-label">Show Section</span>
                </label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Section Title</label>
                <input type="text" class="form-control" name="services_section_title" value="{{ $settings->services_section_title }}" placeholder="e.g., Our Services">
            </div>

            <div class="col-md-6"></div>

            <div class="col-12">
                <label class="form-label">Section Description</label>
                <textarea class="form-control" name="services_section_description" rows="2" placeholder="Describe your services...">{{ $settings->services_section_description }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Select Services (Max 6)</label>
                <div class="multi-select-box">
                    @foreach($availableServices as $service)
                    <div class="multi-select-item">
                        <input type="checkbox" id="service-{{ $service->id }}" name="services_ids[]" value="{{ $service->id }}" 
                            {{ in_array($service->id, $selectedServices) ? 'checked' : '' }}>
                        <label for="service-{{ $service->id }}" style="margin: 0;">{{ $service->title }}</label>
                    </div>
                    @endforeach
                </div>
                <small class="text-muted d-block mt-2">{{ count($availableServices) }} services available • Maximum 6 selections</small>
            </div>
        </div>
    </div>

    {{-- ── Portfolio Section ──────────────────────────────────────── --}}
    <div class="form-section">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4><i class="fas fa-images me-2"></i>Portfolio Section</h4>
            <div class="toggle-switch">
                <label class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="show_portfolio" {{ $settings->show_portfolio ? 'checked' : '' }}>
                    <span class="form-check-label">Show Section</span>
                </label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Section Title</label>
                <input type="text" class="form-control" name="portfolio_section_title" value="{{ $settings->portfolio_section_title }}" placeholder="e.g., Our Work">
            </div>

            <div class="col-md-6"></div>

            <div class="col-12">
                <label class="form-label">Section Description</label>
                <textarea class="form-control" name="portfolio_section_description" rows="2" placeholder="Describe your portfolio...">{{ $settings->portfolio_section_description }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Select Portfolio Items (Max 6)</label>
                <div class="multi-select-box">
                    @foreach($availablePortfolios as $portfolio)
                    <div class="multi-select-item">
                        <input type="checkbox" id="portfolio-{{ $portfolio->id }}" name="portfolio_ids[]" value="{{ $portfolio->id }}" 
                            {{ in_array($portfolio->id, $selectedPortfolios) ? 'checked' : '' }}>
                        <label for="portfolio-{{ $portfolio->id }}" style="margin: 0;">{{ $portfolio->title }}</label>
                    </div>
                    @endforeach
                </div>
                <small class="text-muted d-block mt-2">{{ count($availablePortfolios) }} portfolio items available • Maximum 6 selections</small>
            </div>
        </div>
    </div>

    {{-- ── Testimonials Section ────────────────────────────────── --}}
    <div class="form-section">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4><i class="fas fa-star me-2"></i>Testimonials Section</h4>
            <div class="toggle-switch">
                <label class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="show_testimonials" {{ $settings->show_testimonials ? 'checked' : '' }}>
                    <span class="form-check-label">Show Section</span>
                </label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Section Title</label>
                <input type="text" class="form-control" name="testimonials_section_title" value="{{ $settings->testimonials_section_title }}" placeholder="e.g., Client Testimonials">
            </div>

            <div class="col-md-6">
                <label class="form-label">Number of Testimonials to Show</label>
                <input type="number" class="form-control" name="testimonials_count" value="{{ $settings->testimonials_count }}" min="1" max="20">
                <small class="text-muted">1-20 testimonials</small>
            </div>

            <div class="col-12">
                <label class="form-label">Section Description</label>
                <textarea class="form-control" name="testimonials_section_description" rows="2" placeholder="Describe your testimonials section...">{{ $settings->testimonials_section_description }}</textarea>
            </div>

            @if(count($availableTestimonials) === 0)
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>No testimonials created yet. Create some to display them here.
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- ── Brands Section ────────────────────────────────────────────── --}}
    <div class="form-section">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4><i class="fas fa-briefcase me-2"></i>Brands We Carry Section</h4>
            <div class="toggle-switch">
                <label class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="show_brands" {{ $settings->show_brands ? 'checked' : '' }}>
                    <span class="form-check-label">Show Section</span>
                </label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Section Title</label>
                <input type="text" class="form-control" name="brands_section_title" value="{{ $settings->brands_section_title }}" placeholder="e.g., Brands We Carry">
            </div>

            <div class="col-md-6"></div>

            <div class="col-12">
                <label class="form-label">Section Description</label>
                <textarea class="form-control" name="brands_section_description" rows="2" placeholder="Describe the brands section...">{{ $settings->brands_section_description }}</textarea>
            </div>

            @if(count($availableBrands) === 0)
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>No brands created yet. Create brands to display them in this section.
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- ── FAQ Section ────────────────────────────────────────────────── --}}
    <div class="form-section">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4><i class="fas fa-question-circle me-2"></i>FAQ Section</h4>
            <div class="toggle-switch">
                <label class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="show_faq" {{ $settings->show_faq ? 'checked' : '' }}>
                    <span class="form-check-label">Show Section</span>
                </label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Section Title</label>
                <input type="text" class="form-control" name="faq_section_title" value="{{ $settings->faq_section_title }}" placeholder="e.g., Frequently Asked Questions">
            </div>

            <div class="col-md-6"></div>

            <div class="col-12">
                <label class="form-label">Section Description</label>
                <textarea class="form-control" name="faq_section_description" rows="2" placeholder="Describe the FAQ section...">{{ $settings->faq_section_description }}</textarea>
            </div>

            <div class="col-12">
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>FAQ Management:</strong> FAQs are managed in the 
                    <a href="{{ route('admin.modules.faqs.index') }}" class="alert-link">FAQ Module</a>.
                    Use the toggle to enable or disable FAQs on the landing page.
                </div>
            </div>
        </div>
    </div>
<!-- 
    {{-- ── CTA Section ────────────────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-bullhorn me-2"></i>Call-to-Action (CTA) Section</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Section Title</label>
                <input type="text" class="form-control" name="cta_section_title" value="{{ $settings->cta_section_title }}" placeholder="e.g., Ready to Get Started?">
            </div>

            <div class="col-md-6"></div>

            <div class="col-12">
                <label class="form-label">Section Description</label>
                <textarea class="form-control" name="cta_section_description" rows="3" placeholder="Compelling description to encourage action...">{{ $settings->cta_section_description }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Button Text</label>
                <input type="text" class="form-control" name="cta_button_text" value="{{ $settings->cta_button_text }}" placeholder="e.g., Get Started Now">
            </div>

            <div class="col-md-6">
                <label class="form-label">Button Link</label>
                <input type="url" class="form-control" name="cta_button_link" value="{{ $settings->cta_button_link }}" placeholder="https://example.com/get-started">
            </div>
        </div>
    </div> -->

    {{-- ── Form Actions ───────────────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-dn-dark">
                <i class="fas fa-times me-2"></i>Cancel
            </a>
        </div>
        <div>
            <button type="submit" class="btn btn-gold">
                <i class="fas fa-save me-2"></i>Save Changes
            </button>
        </div>
    </div>

</form>

@endsection

@push('scripts')
<script>
function previewImage(input, previewElementId) {
    const previewElement = document.getElementById(previewElementId);
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewElement.innerHTML = `<img loading="lazy" src="${e.target.result}" alt="Preview">`;
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

function addFaqItem() {
    const container = document.getElementById('faq-items-container');
    const itemCount = container.children.length;
    const newItem = `
        <div class="faq-item">
            <div class="row g-2">
                <div class="col-12">
                    <label class="form-label">Question ${itemCount + 1}</label>
                    <input type="text" class="form-control" name="faq_questions[]" placeholder="Enter question..." required>
                </div>
                <div class="col-12">
                    <label class="form-label">Answer</label>
                    <textarea class="form-control" name="faq_answers[]" rows="2" placeholder="Enter answer..." required></textarea>
                </div>
                <div class="col-12">
                    <button type="button" class="btn btn-sm btn-danger btn-remove-faq" onclick="removeFaqItem(this)">
                        <i class="fas fa-trash me-1"></i>Remove
                    </button>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', newItem);
}

function removeFaqItem(button) {
    button.closest('.faq-item').remove();
}

// Limit multi-select checkboxes to maximum allowed
function limitMultiSelect(inputName, maxCount) {
    const checkboxes = document.querySelectorAll(`input[name="${inputName}"]`);
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checked = Array.from(checkboxes).filter(cb => cb.checked).length;
            if (checked > maxCount) {
                this.checked = false;
            }
        });
    });
}

// Initialize multi-select limits on page load
document.addEventListener('DOMContentLoaded', function() {
    limitMultiSelect('services_ids[]', 6);
    limitMultiSelect('portfolio_ids[]', 6);
});
</script>
@endpush
