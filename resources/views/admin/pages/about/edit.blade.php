@extends('layouts.admin')

@section('title', 'About Page CMS')

@section('breadcrumb')
    <li class="breadcrumb-item active">About Page</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-info-circle me-2"></i>About Page CMS</h1>
        <p class="page-subtitle">Manage your About page content.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.about-page.update') }}" enctype="multipart/form-data" class="form-dn">
    @csrf

    <div class="form-section">
        <h4><i class="fas fa-heading me-2"></i>Section Titles</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Hero Section Title</label>
                <input type="text" class="form-control" name="hero_title" value="{{ $settings->hero_title }}" placeholder="About DeraNexa">
            </div>

            <div class="col-md-6">
                <label class="form-label">Welcome Section Title</label>
                <input type="text" class="form-control" name="welcome_title" value="{{ $settings->welcome_title }}" placeholder="Who We Are">
            </div>

            <div class="col-md-6">
                <label class="form-label">Engagement Section Title</label>
                <input type="text" class="form-control" name="engagement_title" value="{{ $settings->engagement_title }}" placeholder="Our Engagement Approach">
            </div>

            <div class="col-md-6">
                <label class="form-label">Values Section Title</label>
                <input type="text" class="form-control" name="values_title" value="{{ $settings->values_title }}" placeholder="Our Values">
            </div>

            <div class="col-12">
                <label class="form-label">Team Section Title</label>
                <input type="text" class="form-control" name="team_title" value="{{ $settings->team_title }}" placeholder="Our Team">
            </div>
        </div>
    </div>

    <div class="form-section">
        <h4><i class="fas fa-rocket me-2"></i>Hero Section</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Hero Description</label>
                <textarea class="form-control" name="hero_description" rows="3">{{ $settings->hero_description }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Hero Image</label>
                <input type="file" class="form-control" name="hero_image" accept="image/*">
                @if($settings->hero_image)
                    <img loading="lazy" src="{{ asset('storage/' . $settings->hero_image) }}" alt="Hero" style="max-width: 200px; margin-top: 10px;">
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label">Mobile Hero Image</label>
                <input type="file" class="form-control" name="hero_mobile_image" accept="image/*">
                <small class="text-muted">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used.</small>
                @if($settings->hero_mobile_image)
                    <div class="preview-box mt-2">
                        <img loading="lazy" src="{{ asset('storage/' . $settings->hero_mobile_image) }}" alt="Mobile Hero">
                    </div>
                @endif
                @error('hero_mobile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="form-section">
        <h4><i class="fas fa-heading me-2"></i>Welcome Section</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Welcome Description</label>
                <textarea class="form-control" name="welcome_description" rows="4">{{ $settings->welcome_description }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Welcome Image</label>
                <input type="file" class="form-control" name="welcome_image" accept="image/*">
                @if($settings->welcome_image)
                    <img loading="lazy" src="{{ asset('storage/' . $settings->welcome_image) }}" alt="Welcome" style="max-width: 200px; margin-top: 10px; border-radius: 0.35rem;">
                @endif
            </div>
        </div>
    </div>

    <div class="form-section">
        <h4><i class="fas fa-heart me-2"></i>Engagement & Values Section</h4>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label">Engagement Title</label>
                <input type="text" class="form-control" name="engagement_title" value="{{ $settings->engagement_title }}" placeholder="Our Engagement Approach">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Engagement Subtitle</label>
                <input type="text" class="form-control" name="engagement_subtitle" value="{{ $settings->engagement_subtitle }}" placeholder="How we work with our clients">
            </div>

            <div class="col-12">
                <label class="form-label">Engagement Content</label>
                <textarea id="engagement-content-editor" class="form-control" name="engagement_content" rows="5" placeholder="Describe your engagement approach...">{{ $settings->engagement_content }}</textarea>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Values Title</label>
                <input type="text" class="form-control" name="values_title" value="{{ $settings->values_title }}" placeholder="Our Values">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Values Subtitle</label>
                <input type="text" class="form-control" name="values_subtitle" value="{{ $settings->values_subtitle }}" placeholder="Principles that guide everything we do">
            </div>

            <div class="col-12">
                <label class="form-label">Values Cards</label>
                <p class="form-text text-muted mb-2">Add exactly 4 cards with icon class, title and description. Each card will render in a single row on the frontend.</p>
            </div>

            @php
                $valuesCards = is_array($settings->values_content) ? $settings->values_content : [];
            @endphp

            @for ($i = 0; $i < 4; $i++)
                @php $card = $valuesCards[$i] ?? []; @endphp
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card p-3 mb-3" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                        <h5 class="mb-3">Card {{ $i + 1 }}</h5>
                        <label class="form-label">Icon Class</label>
                        <input type="text" class="form-control" name="values_content[{{ $i }}][icon]" value="{{ $card['icon'] ?? '' }}" placeholder="fas fa-award">
                        <label class="form-label mt-3">Title</label>
                        <input type="text" class="form-control" name="values_content[{{ $i }}][title]" value="{{ $card['title'] ?? '' }}" placeholder="Excellence">
                        <label class="form-label mt-3">Description</label>
                        <textarea class="form-control" name="values_content[{{ $i }}][description]" rows="3" placeholder="Describe this value...">{{ $card['description'] ?? '' }}</textarea>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    <div class="form-section">

        <div class="row g-3">
            <div class="col-12">
                <label class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="show_team" {{ $settings->show_team ? 'checked' : '' }}>
                    <span class="form-check-label">Show Team Section</span>
                </label>
            </div>

            <div class="col-12">
                <label class="form-label">Team Section Title</label>
                <input type="text" class="form-control" name="team_title" value="{{ $settings->team_title }}" placeholder="Our Team">
            </div>
            <div class="col-12">
                <label class="form-label">Team Section Sub Title</label>
                <input type="text" class="form-control" name="team_subtitle" value="{{ $settings->team_subtitle }}" placeholder="Meet the people behind our success">
            </div>
        </div>
    </div>

    <div class="d-flex gap-2" style="margin-top: 2rem;">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Save Changes
        </button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
    </div>
</form>

@push('styles')
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.css">
@endpush

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.umd.js"></script>
<script>
const { ClassicEditor, Essentials, Heading, Bold, Italic, Link, List, Paragraph, Underline, Image, ImageUpload } = CKEDITOR;

ClassicEditor
    .create(document.getElementById('engagement-content-editor'), {
        plugins: [Essentials, Heading, Bold, Italic, Underline, Link, List, Paragraph, Image, ImageUpload],
        toolbar: ['heading', '|', 'bold', 'italic', 'underline', 'link', 'bulletedList', 'numberedList', '|', 'imageUpload'],
        image: {
            upload: {
                types: ['jpeg', 'png', 'gif', 'webp']
            }
        },
        simpleUpload: {
            uploadUrl: '{{ route('upload-ckeditor') }}',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }
    })
    .catch(error => console.error(error));
</script>
@endpush

@endsection
