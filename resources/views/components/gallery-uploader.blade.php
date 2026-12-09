@props([
    'name' => 'gallery_files',
    'label' => 'Upload Gallery Images',
    'folder' => 'gallery',
    'sizes' => ['portfolio_gallery', 'medium'],
    'images' => [],
    'maxImages' => 10,
    'maxSize' => 5120,
])

<div class="gallery-uploader-wrapper mb-3">
    <label class="form-label">
        {{ $label }}
    </label>

    <!-- File input -->
    <input
        type="file"
        class="form-control"
        name="{{ $name }}[]"
        accept="image/jpeg,image/png,image/gif,image/webp"
        multiple
    >

    <!-- Info text -->
    <small class="d-block text-muted mt-2">
        <i class="fas fa-info-circle"></i>
        Max {{ $maxImages }} images | Max {{ $maxSize / 1024 }}MB each
    </small>

    <!-- Existing images preview -->
    @if(count($images) > 0)
        <div class="mt-3">
            <label class="form-label text-muted">Uploaded Images ({{ count($images) }}/{{ $maxImages }})</label>
            <div class="gallery-preview-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 1rem;">
                @foreach($images as $index => $image)
                    <div class="gallery-preview-item" 
                         data-image-path="{{ $image }}"
                         style="position: relative; border-radius: 0.5rem; overflow: hidden; border: 1px solid rgba(201, 169, 110, 0.3); background: #2a2a2a; cursor: pointer;">
                        <img loading="lazy" src="{{ asset('storage/' . $image) }}" 
                             alt="Gallery image" 
                             style="width: 100%; height: 100px; object-fit: cover; display: block; transition: opacity 0.3s ease;"
                             class="gallery-item-img">
                        
                        <!-- Delete button (X icon) -->
                        <button type="button" 
                                class="gallery-delete-btn"
                                style="position: absolute; top: 4px; right: 4px; width: 24px; height: 24px; padding: 0; border: none; background: rgba(255, 67, 67, 0.9); color: white; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: bold; opacity: 0; transition: opacity 0.3s ease, background 0.2s ease; z-index: 10; line-height: 1;">
                            <i class="fas fa-times"></i>
                        </button>
                        
                        <!-- Hover overlay info -->
                        <div class="gallery-item-info" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease;">
                            <small style="color: var(--dn-gold); text-align: center; padding: 0.5rem; font-size: 11px; word-break: break-all;">
                                {{ basename($image) }}
                            </small>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Hidden input to store deleted images -->
            <input type="hidden" name="gallery_deleted" id="gallery_deleted" value="">
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deletedImagesInput = document.getElementById('gallery_deleted');
    const deletedImages = new Set();

    // Handle gallery preview item interactions
    document.querySelectorAll('.gallery-preview-item').forEach(item => {
        const deleteBtn = item.querySelector('.gallery-delete-btn');
        const deleteIcon = deleteBtn?.querySelector('i');
        
        // Show delete button and info on hover
        item.addEventListener('mouseover', function() {
            if (deleteBtn) deleteBtn.style.opacity = '1';
            this.querySelector('.gallery-item-info').style.opacity = '1';
            this.querySelector('.gallery-item-img').style.opacity = '0.6';
        });
        
        item.addEventListener('mouseout', function() {
            if (deleteBtn && !item.classList.contains('deleted')) {
                deleteBtn.style.opacity = '0';
            }
            this.querySelector('.gallery-item-info').style.opacity = '0';
            this.querySelector('.gallery-item-img').style.opacity = this.classList.contains('deleted') ? '0.3' : '1';
        });
        
        // Handle delete button click
        if (deleteBtn) {
            deleteBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const imagePath = item.dataset.imagePath;
                
                if (item.classList.contains('deleted')) {
                    // Undelete
                    item.classList.remove('deleted');
                    deleteBtn.style.background = 'rgba(255, 67, 67, 0.9)';
                    item.querySelector('.gallery-item-img').style.opacity = '1';
                    deletedImages.delete(imagePath);
                } else {
                    // Delete
                    item.classList.add('deleted');
                    deleteBtn.style.background = 'rgba(76, 175, 80, 0.9)';
                    item.querySelector('.gallery-item-img').style.opacity = '0.3';
                    deletedImages.add(imagePath);
                }
                
                // Update hidden input with deleted images
                deletedImagesInput.value = Array.from(deletedImages).join(',');
                console.log('Deleted images:', deletedImagesInput.value);
            });
        }
    });
    
    // Save deleted images before form submission
    const portfolioForm = document.getElementById('portfolio-form');
    if (portfolioForm) {
        portfolioForm.addEventListener('submit', function(e) {
            // Update the hidden input with all deleted images
            deletedImagesInput.value = Array.from(deletedImages).join(',');
            console.log('Submitting with deleted images:', deletedImagesInput.value);
        });
    }
});
</script>

<style>
    .gallery-preview-item.deleted {
        opacity: 0.7;
    }
    
    .gallery-delete-btn:hover {
        background: rgba(255, 100, 100, 1) !important;
        transform: scale(1.1);
    }
</style>
@endpush

