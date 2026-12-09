@extends('layouts.admin')
@section('title','Add Service')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
    <li class="breadcrumb-item active">Add Service</li>
@endsection
@section('content')
<div class="admin-page-header">
    <div class="page-title-group"><h1 class="page-title"><i class="fas fa-plus-circle me-2"></i>Add Service</h1></div>
    <a href="{{ route('admin.services.index') }}" class="btn btn-dn-dark"><i class="fas fa-arrow-left me-2"></i>Back</a>
</div>
<form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
@csrf
<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-server me-2"></i>Service Details</div>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required autofocus>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="5" class="form-control">{{ old('description') }}</textarea>
                </div>

                {{-- Hero Section --}}
                <div class="col-12">
                    <div class="form-section-title"><i class="fas fa-image me-2"></i>Hero Section</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Hero Background Image</label>
                    <input type="file" name="hero_image" accept="image/*" class="form-control @error('hero_image') is-invalid @enderror">
                    <div class="form-text">Image to display as hero background. Max 2MB.</div>
                    @error('hero_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Mobile Hero Image</label>
                    <input type="file" name="hero_mobile_image" accept="image/*" class="form-control @error('hero_mobile_image') is-invalid @enderror">
                    <div class="form-text">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used. Max 2MB.</div>
                    @error('hero_mobile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Hero Description</label>
                    <textarea name="hero_description" rows="2" class="form-control" placeholder="Text to display on hero background">{{ old('hero_description') }}</textarea>
                </div>

                {{-- Card Section --}}
                <div class="col-12">
                    <div class="form-section-title"><i class="fas fa-credit-card me-2"></i>Card Display</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Card Image</label>
                    <input type="file" name="card_image" accept="image/*" class="form-control @error('card_image') is-invalid @enderror">
                    <div class="form-text">Image to display on service card. Max 2MB.</div>
                    @error('card_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-sm-6">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title') }}" class="form-control">
                </div>
                <div class="col-sm-6">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" rows="2" class="form-control">{{ old('meta_description') }}</textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="form-card mb-4">
            <div class="form-section-title"><i class="fas fa-cog me-2"></i>Settings</div>
            <div class="mb-3">
                <label class="form-label">Icon Class</label>
                <input type="text" name="icon" value="{{ old('icon','fa-server') }}" class="form-control" placeholder="e.g. fa-server">
                <div class="form-text">Font Awesome class name.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Display Order</label>
                <input type="number" name="order" value="{{ old('order',0) }}" class="form-control" min="0">
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ old('status','active')==='active'?'selected':'' }}>Active</option>
                    <option value="inactive" {{ old('status')==='inactive'?'selected':'' }}>Inactive</option>
                </select>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="show_on_landing" value="1" id="showLanding" {{ old('show_on_landing') ? 'checked' : '' }}>
                <label class="form-check-label" for="showLanding">Show on Landing Page</label>
            </div>
        </div>
        <button type="submit" class="btn btn-gold w-100"><i class="fas fa-save me-2"></i>Create Service</button>
    </div>
</div>
</form>
@endsection
