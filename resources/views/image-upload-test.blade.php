@extends('layouts.admin')

@section('title', 'Image Upload Test')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card" style="background: #1a1a1a; border: 1px solid #C9A96E;">
                <div class="card-header" style="background: rgba(201,169,110,0.1); border-bottom: 1px solid #C9A96E;">
                    <h3 class="mb-0" style="color: #C9A96E;">
                        <i class="fas fa-image me-2"></i>Image Upload Test Suite
                    </h3>
                </div>
                <div class="card-body" style="color: #e8dcc8;">

                    <div class="alert alert-info" style="background: rgba(13,110,253,0.1); border-color: #0d6efd; color: #0d6efd;">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Development Mode Only:</strong> This page is only visible when <code>APP_DEBUG=true</code>
                    </div>

                    <!-- Test 1: Single Image Upload -->
                    <div class="card mb-3" style="background: #0a0a0a; border: 1px solid rgba(201,169,110,0.2);">
                        <div class="card-header" style="background: rgba(201,169,110,0.05);">
                            <h5 class="mb-0">Test 1: Single Image Upload</h5>
                        </div>
                        <div class="card-body">
                            <form id="singleUploadForm" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="singleImage" class="form-label">Select Image</label>
                                    <input type="file" class="form-control" id="singleImage" name="image" accept="image/*" required>
                                    <small class="text-muted">Max 5MB. Formats: JPEG, PNG, GIF, WebP</small>
                                </div>
                                <button type="submit" class="btn btn-gold">Upload Single Image</button>
                                <div id="singleResult" class="mt-3" style="display: none;"></div>
                            </form>
                        </div>
                    </div>

                    <!-- Test 2: Multiple Images Upload -->
                    <div class="card mb-3" style="background: #0a0a0a; border: 1px solid rgba(201,169,110,0.2);">
                        <div class="card-header" style="background: rgba(201,169,110,0.05);">
                            <h5 class="mb-0">Test 2: Multiple Images Upload</h5>
                        </div>
                        <div class="card-body">
                            <form id="multipleUploadForm" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="multipleImages" class="form-label">Select Multiple Images</label>
                                    <input type="file" class="form-control" id="multipleImages" name="images[]" accept="image/*" multiple required>
                                    <small class="text-muted">Select 2+ images. Each max 5MB</small>
                                </div>
                                <button type="submit" class="btn btn-gold">Upload Multiple Images</button>
                                <div id="multipleResult" class="mt-3" style="display: none;"></div>
                            </form>
                        </div>
                    </div>

                    <!-- Test 3: Image Validation -->
                    <div class="card mb-3" style="background: #0a0a0a; border: 1px solid rgba(201,169,110,0.2);">
                        <div class="card-header" style="background: rgba(201,169,110,0.05);">
                            <h5 class="mb-0">Test 3: Image Validation</h5>
                        </div>
                        <div class="card-body">
                            <form id="validateForm" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="validateImage" class="form-label">Select Image to Validate</label>
                                    <input type="file" class="form-control" id="validateImage" name="image" required>
                                </div>
                                <button type="submit" class="btn btn-gold">Validate Image</button>
                                <div id="validateResult" class="mt-3" style="display: none;"></div>
                            </form>
                        </div>
                    </div>

                    <!-- Test 4: Resize Image -->
                    <div class="card mb-3" style="background: #0a0a0a; border: 1px solid rgba(201,169,110,0.2);">
                        <div class="card-header" style="background: rgba(201,169,110,0.05);">
                            <h5 class="mb-0">Test 4: Resize Image</h5>
                        </div>
                        <div class="card-body">
                            <form id="resizeForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="resizePath" class="form-label">Image Path</label>
                                        <input type="text" class="form-control" id="resizePath" name="path" placeholder="e.g., test/image.jpg" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="resizeWidth" class="form-label">Width (px)</label>
                                        <input type="number" class="form-control" id="resizeWidth" name="width" value="600" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="resizeHeight" class="form-label">Height (px)</label>
                                        <input type="number" class="form-control" id="resizeHeight" name="height" value="400" required>
                                    </div>
                                </div>
                                <div class="mb-3 mt-3">
                                    <label for="resizeMode" class="form-label">Resize Mode</label>
                                    <select class="form-select" id="resizeMode" name="mode" required>
                                        <option value="resize">Resize (maintain aspect)</option>
                                        <option value="crop">Crop (fill dimensions)</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-gold">Resize Image</button>
                                <div id="resizeResult" class="mt-3" style="display: none;"></div>
                            </form>
                        </div>
                    </div>

                    <!-- Test 5: Delete Image -->
                    <div class="card mb-3" style="background: #0a0a0a; border: 1px solid rgba(201,169,110,0.2);">
                        <div class="card-header" style="background: rgba(201,169,110,0.05);">
                            <h5 class="mb-0">Test 5: Delete Image</h5>
                        </div>
                        <div class="card-body">
                            <form id="deleteForm">
                                <div class="mb-3">
                                    <label for="deletePath" class="form-label">Image Path to Delete</label>
                                    <input type="text" class="form-control" id="deletePath" name="path" placeholder="e.g., test/image.jpg" required>
                                </div>
                                <button type="submit" class="btn btn-danger">Delete Image</button>
                                <div id="deleteResult" class="mt-3" style="display: none;"></div>
                            </form>
                        </div>
                    </div>

                    <!-- Test 6: View Sizes -->
                    <div class="card mb-3" style="background: #0a0a0a; border: 1px solid rgba(201,169,110,0.2);">
                        <div class="card-header" style="background: rgba(201,169,110,0.05);">
                            <h5 class="mb-0">Test 6: Available Image Sizes</h5>
                        </div>
                        <div class="card-body">
                            <button type="button" class="btn btn-gold" id="getSizesBtn">Load Image Sizes</button>
                            <div id="sizesResult" class="mt-3" style="display: none;"></div>
                        </div>
                    </div>

                    <!-- Test 7: List Images in Folder -->
                    <div class="card mb-3" style="background: #0a0a0a; border: 1px solid rgba(201,169,110,0.2);">
                        <div class="card-header" style="background: rgba(201,169,110,0.05);">
                            <h5 class="mb-0">Test 7: List Images in Folder</h5>
                        </div>
                        <div class="card-body">
                            <form id="listForm">
                                <div class="mb-3">
                                    <label for="listFolder" class="form-label">Folder Path</label>
                                    <input type="text" class="form-control" id="listFolder" name="folder" placeholder="e.g., test" value="test" required>
                                </div>
                                <button type="submit" class="btn btn-gold">List Images</button>
                                <div id="listResult" class="mt-3" style="display: none;"></div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const apiToken = document.querySelector('meta[name="csrf-token"]').content;

// Helper function to display results
function displayResult(elementId, data, isError = false) {
    const resultDiv = document.getElementById(elementId);
    resultDiv.style.display = 'block';
    
    if (isError) {
        resultDiv.innerHTML = `
            <div class="alert alert-danger">
                <strong>Error:</strong> ${data}
            </div>
        `;
    } else {
        resultDiv.innerHTML = `
            <pre style="background: #0a0a0a; padding: 1rem; border-radius: 0.5rem; color: #00ff00; overflow-x: auto;">
${JSON.stringify(data, null, 2)}
            </pre>
        `;
    }
}

// Test 1: Single Upload
document.getElementById('singleUploadForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append('image', document.getElementById('singleImage').files[0]);
    
    try {
        const response = await fetch('/api/images/upload', {
            method: 'POST',
            body: formData,
            headers: { 'X-CSRF-TOKEN': apiToken }
        });
        const data = await response.json();
        displayResult('singleResult', data, !response.ok);
    } catch (error) {
        displayResult('singleResult', error.message, true);
    }
});

// Test 2: Multiple Upload
document.getElementById('multipleUploadForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData();
    Array.from(document.getElementById('multipleImages').files).forEach((file, i) => {
        formData.append('images[]', file);
    });
    
    try {
        const response = await fetch('{{ route("dev.images.test-multiple") }}', {
            method: 'POST',
            body: formData,
            headers: { 'X-CSRF-TOKEN': apiToken }
        });
        const data = await response.json();
        displayResult('multipleResult', data, !response.ok);
    } catch (error) {
        displayResult('multipleResult', error.message, true);
    }
});

// Test 3: Validate
document.getElementById('validateForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append('image', document.getElementById('validateImage').files[0]);
    
    try {
        const response = await fetch('{{ route("dev.images.test-validate") }}', {
            method: 'POST',
            body: formData,
            headers: { 'X-CSRF-TOKEN': apiToken }
        });
        const data = await response.json();
        displayResult('validateResult', data, !response.ok);
    } catch (error) {
        displayResult('validateResult', error.message, true);
    }
});

// Test 4: Resize
document.getElementById('resizeForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = new FormData(e.target);
    
    try {
        const response = await fetch('{{ route("dev.images.test-resize") }}', {
            method: 'POST',
            body: data,
            headers: { 'X-CSRF-TOKEN': apiToken }
        });
        const result = await response.json();
        displayResult('resizeResult', result, !response.ok);
    } catch (error) {
        displayResult('resizeResult', error.message, true);
    }
});

// Test 5: Delete
document.getElementById('deleteForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const path = document.getElementById('deletePath').value;
    
    if (!confirm('Are you sure you want to delete this image?')) return;
    
    try {
        const response = await fetch(`/api/images/${encodeURIComponent(path)}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': apiToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ path })
        });
        const data = await response.json();
        displayResult('deleteResult', data, !response.ok);
    } catch (error) {
        displayResult('deleteResult', error.message, true);
    }
});

// Test 6: Get Sizes
document.getElementById('getSizesBtn').addEventListener('click', async () => {
    try {
        const response = await fetch('{{ route("dev.images.sizes") }}');
        const data = await response.json();
        displayResult('sizesResult', data, !response.ok);
    } catch (error) {
        displayResult('sizesResult', error.message, true);
    }
});

// Test 7: List Images
document.getElementById('listForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const folder = document.getElementById('listFolder').value;
    
    try {
        const response = await fetch(`{{ route("dev.images.list") }}?folder=${encodeURIComponent(folder)}`);
        const data = await response.json();
        displayResult('listResult', data, !response.ok);
    } catch (error) {
        displayResult('listResult', error.message, true);
    }
});
</script>
@endpush

@push('styles')
<style>
    .btn-gold {
        background: #C9A96E;
        color: #0a0a0a;
        border: none;
        font-weight: 600;
    }
    
    .btn-gold:hover {
        background: #e8dcc8;
        color: #0a0a0a;
    }
    
    pre {
        font-family: 'Courier New', monospace;
        font-size: 0.85rem;
        max-height: 400px;
    }
</style>
@endpush

@endsection
