@extends('layouts.admin')
@section('title','Edit Service')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="admin-page-header">
    <div class="page-title-group"><h1 class="page-title"><i class="fas fa-pen me-2"></i>Edit Service</h1><p class="page-subtitle">{{ $service->title }}</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.services.show', $service) }}" class="btn btn-dn-dark"><i class="fas fa-eye me-2"></i>View</a>
        <a href="{{ route('admin.services.index') }}" class="btn btn-dn-dark"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
</div>
<form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-server me-2"></i>Service Details</div>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title',$service->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="5" class="form-control">{{ old('description',$service->description) }}</textarea>
                </div>

                {{-- Hero Section --}}
                <div class="col-12">
                    <div class="form-section-title"><i class="fas fa-image me-2"></i>Hero Section</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Hero Background Image</label>
                    <input type="file" name="hero_image" accept="image/*" class="form-control @error('hero_image') is-invalid @enderror">
                    <div class="form-text">Image to display as hero background. Max 2MB.</div>
                    @if($service->hero_image)
                        <div class="mt-2"><small>Current: <img loading="lazy" src="{{ asset('storage/' . $service->hero_image) }}" alt="Hero" style="max-height: 80px; border-radius: 4px;"></small></div>
                    @endif
                    @error('hero_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Mobile Hero Image</label>
                    <input type="file" name="hero_mobile_image" accept="image/*" class="form-control @error('hero_mobile_image') is-invalid @enderror">
                    <div class="form-text">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used. Max 2MB.</div>
                    @if($service->hero_mobile_image)
                        <div class="mt-2"><small>Current: <img loading="lazy" src="{{ asset('storage/' . $service->hero_mobile_image) }}" alt="Mobile Hero" style="max-height: 80px; border-radius: 4px;"></small></div>
                    @endif
                    @error('hero_mobile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Hero Description</label>
                    <textarea name="hero_description" rows="2" class="form-control" placeholder="Text to display on hero background">{{ old('hero_description',$service->hero_description) }}</textarea>
                </div>

                {{-- Card Section --}}
                <div class="col-12">
                    <div class="form-section-title"><i class="fas fa-credit-card me-2"></i>Card Display</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Card Image</label>
                    <input type="file" name="card_image" accept="image/*" class="form-control @error('card_image') is-invalid @enderror">
                    <div class="form-text">Image to display on service card. Max 2MB.</div>
                    @if($service->card_image)
                        <div class="mt-2"><small>Current: <img loading="lazy" src="{{ asset('storage/' . $service->card_image) }}" alt="Card" style="max-height: 80px; border-radius: 4px;"></small></div>
                    @endif
                    @error('card_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-sm-6">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title',$service->meta_title) }}" class="form-control">
                </div>
                <div class="col-sm-6">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" rows="2" class="form-control">{{ old('meta_description',$service->meta_description) }}</textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="form-card mb-4">
            <div class="form-section-title"><i class="fas fa-cog me-2"></i>Settings</div>
            <div class="mb-3">
                <label class="form-label">Icon Class</label>
                <input type="text" name="icon" value="{{ old('icon',$service->icon) }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Display Order</label>
                <input type="number" name="order" value="{{ old('order',$service->order) }}" class="form-control" min="0">
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ (old('status',$service->status))==='active'?'selected':'' }}>Active</option>
                    <option value="inactive" {{ (old('status',$service->status))==='inactive'?'selected':'' }}>Inactive</option>
                </select>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="show_on_landing" value="1" id="showLanding" {{ old('show_on_landing',$service->show_on_landing) ? 'checked' : '' }}>
                <label class="form-check-label" for="showLanding">Show on Landing Page</label>
            </div>
        </div>
        <div class="mb-3" style="background:rgba(201,169,110,0.04);border:1px solid var(--dn-border);border-radius:0.5rem;padding:0.75rem;font-size:0.8rem;">
            <div style="color:var(--dn-text-muted);">Slug</div>
            <div style="color:var(--dn-gold);font-family:monospace;">{{ $service->slug }}</div>
        </div>
        <button type="submit" class="btn btn-gold w-100"><i class="fas fa-save me-2"></i>Update Service</button>
    </div>
</div>
</form>
@endsection
