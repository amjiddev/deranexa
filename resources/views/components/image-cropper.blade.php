@props([
    'imageUrl' => '',
    'imagePath' => '',
    'aspectRatio' => null,
    'modalId' => 'imageCropperModal',
])

<!-- Image Cropper Modal -->
<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="image-cropper-container">
                    <img id="cropperImage" loading="lazy" src="{{ $imageUrl }}" alt="Image to crop" style="max-width: 100%;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="cropperSaveBtn">Save Cropped Image</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/cropperjs/dist/cropper.css">
<script src="https://unpkg.com/cropperjs"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('{{ $modalId }}');
    const cropperImage = document.getElementById('cropperImage');
    const saveBtn = document.getElementById('cropperSaveBtn');
    let cropper = null;

    // Initialize cropper when modal is shown
    modal.addEventListener('shown.bs.modal', function() {
        if (!cropper) {
            cropper = new Cropper(cropperImage, {
                aspectRatio: @if($aspectRatio) {{ $aspectRatio }} @else NaN @endif,
                autoCropArea: 0.8,
                responsive: true,
                restore: true,
                guides: true,
                center: true,
                highlight: true,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: true,
            });
        }
    });

    // Save cropped image
    saveBtn.addEventListener('click', function() {
        if (cropper) {
            const canvas = cropper.getCroppedCanvas();
            
            // Convert canvas to blob and upload
            canvas.toBlob(async function(blob) {
                const file = new File([blob], 'cropped-image.jpg', { type: 'image/jpeg' });
                
                // You can now use the file with ImageUploader
                // Example: await uploader.uploadFile(file);
                
                // Or trigger a custom event
                const event = new CustomEvent('imageCropped', { detail: { file, canvas } });
                document.dispatchEvent(event);

                // Close modal
                const bsModal = bootstrap.Modal.getInstance(modal);
                bsModal.hide();
            }, 'image/jpeg', 0.9);
        }
    });

    // Destroy cropper when modal is hidden
    modal.addEventListener('hidden.bs.modal', function() {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    });
});
</script>
@endpush

@push('styles')
<style>
    .image-cropper-container {
        max-height: 500px;
        overflow: auto;
    }

    .cropper-canvas,
    .cropper-drag-box,
    .cropper-crop-box,
    .cropper-modal {
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
    }

    .cropper-container {
        position: relative;
        direction: ltr;
        font-size: 0;
        text-align: center;
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
    }
</style>
@endpush
