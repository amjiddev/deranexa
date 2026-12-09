@extends('layouts.admin')
@section('title','Edit Sub-Service')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sub-services.index') }}">Sub-Services</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="admin-page-header">
    <div class="page-title-group"><h1 class="page-title"><i class="fas fa-pen me-2"></i>Edit Sub-Service</h1><p class="page-subtitle">{{ $subService->title }}</p></div>
    <a href="{{ route('admin.sub-services.index') }}" class="btn btn-dn-dark"><i class="fas fa-arrow-left me-2"></i>Back</a>
</div>
<form method="POST" action="{{ route('admin.sub-services.update', $subService) }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-stream me-2"></i>Details</div>
            <div class="row g-3">
                <div class="col-sm-6">
                    <label class="form-label">Parent Service <span class="text-danger">*</span></label>
                    <select name="service_id" class="form-select" required>
                        @foreach($services as $svc)
                        <option value="{{ $svc->id }}" {{ old('service_id',$subService->service_id)==$svc->id?'selected':'' }}>{{ $svc->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label">Icon Class</label>
                    <input type="text" name="icon" value="{{ old('icon',$subService->icon) }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title',$subService->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" class="form-control">{{ old('description',$subService->description) }}</textarea>
                </div>

                {{-- Hero Section --}}
                <div class="col-12">
                    <div class="form-section-title"><i class="fas fa-image me-2"></i>Hero Section</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Hero Background Image</label>
                    <input type="file" name="hero_image" accept="image/*" class="form-control @error('hero_image') is-invalid @enderror">
                    <div class="form-text">Image to display as hero background. Max 2MB.</div>
                    @if($subService->hero_image)
                        <div class="mt-2"><small>Current: <img loading="lazy" src="{{ asset('storage/' . $subService->hero_image) }}" alt="Hero" style="max-height: 80px; border-radius: 4px;"></small></div>
                    @endif
                    @error('hero_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Mobile Hero Image</label>
                    <input type="file" name="hero_mobile_image" accept="image/*" class="form-control @error('hero_mobile_image') is-invalid @enderror">
                    <div class="form-text">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used. Max 2MB.</div>
                    @if($subService->hero_mobile_image)
                        <div class="mt-2"><small>Current: <img loading="lazy" src="{{ asset('storage/' . $subService->hero_mobile_image) }}" alt="Mobile Hero" style="max-height: 80px; border-radius: 4px;"></small></div>
                    @endif
                    @error('hero_mobile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Hero Description</label>
                    <textarea name="hero_description" rows="2" class="form-control" placeholder="Text to display on hero background">{{ old('hero_description',$subService->hero_description) }}</textarea>
                </div>

                {{-- Card Section --}}
                <div class="col-12">
                    <div class="form-section-title"><i class="fas fa-credit-card me-2"></i>Card Display</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Card Image</label>
                    <input type="file" name="card_image" accept="image/*" class="form-control @error('card_image') is-invalid @enderror">
                    <div class="form-text">Image to display on sub-service card. Max 2MB.</div>
                    @if($subService->card_image)
                        <div class="mt-2"><small>Current: <img loading="lazy" src="{{ asset('storage/' . $subService->card_image) }}" alt="Card" style="max-height: 80px; border-radius: 4px;"></small></div>
                    @endif
                    @error('card_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="form-card mb-4">
            <div class="form-section-title"><i class="fas fa-cog me-2"></i>Settings</div>
            <div class="mb-3"><label class="form-label">Order</label><input type="number" name="order" value="{{ old('order',$subService->order) }}" class="form-control" min="0"></div>
            <div class="mb-3"><label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active"   {{ old('status',$subService->status)==='active'?'selected':'' }}>Active</option>
                    <option value="inactive" {{ old('status',$subService->status)==='inactive'?'selected':'' }}>Inactive</option>
                </select>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="show_on_landing" value="1" id="showLanding" {{ old('show_on_landing',$subService->show_on_landing)?'checked':'' }}>
                <label class="form-check-label" for="showLanding">Show on Landing</label>
            </div>
        </div>
        <button type="submit" class="btn btn-gold w-100"><i class="fas fa-save me-2"></i>Update</button>
    </div>
</div>
</form>
@endsection
