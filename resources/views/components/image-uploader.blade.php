@props([
    'name' => 'image',
    'label' => 'Upload Image',
    'folder' => 'uploads',
    'sizes' => ['medium'],
    'preview' => null,
    'previewClass' => 'img-thumbnail',
    'hint' => null,
    'required' => false,
    'maxSize' => 5120,
    'allowedTypes' => 'image/jpeg,image/png,image/gif,image/webp',
])

<div class="image-uploader-wrapper mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if ($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <!-- File input -->
    <input
        type="file"
        class="form-control image-file-input"
        id="{{ $name }}"
        name="{{ $name }}"
        accept="{{ $allowedTypes }}"
        @required($required)
    >

    <!-- Info text -->
    <small class="d-block text-muted mt-2">
        <i class="fas fa-info-circle"></i>
        Max size: {{ $maxSize / 1024 }}MB | Supported: JPEG, PNG, GIF, WebP
    </small>

    <!-- Current preview if editing -->
    @if ($preview)
        <div class="mt-3">
            <div class="image-preview">
                <img loading="lazy" src="{{ $preview }}" class="{{ $previewClass }}" style="max-height: 150px;">
                <small class="d-block text-muted mt-2">Current image</small>
            </div>
        </div>
    @endif

    <!-- Hint text -->
    @if ($hint)
        <small class="d-block text-muted mt-2">{{ $hint }}</small>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Find all image file inputs
    document.querySelectorAll('.image-file-input').forEach(fileInput => {
        fileInput.addEventListener('change', function(e) {
            // Simply let the form submission handle the file upload
            // The files are already selected and will be sent with the form
            console.log('Selected file: ' + (this.files[0]?.name || 'none'));
        });
    });
});
</script>
@endpush
