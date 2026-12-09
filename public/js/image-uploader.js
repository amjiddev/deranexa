/**
 * Image Uploader Utility
 * Handles image uploads with preview, validation, and optional resizing
 * Supports Dropzone.js integration for drag-drop functionality
 */

class ImageUploader {
    constructor(options = {}) {
        this.options = {
            folder: 'uploads',
            sizes: ['medium'],
            maxSize: 5120, // KB
            allowedTypes: ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            onUploadStart: null,
            onUploadProgress: null,
            onUploadSuccess: null,
            onUploadError: null,
            onValidationError: null,
            ...options
        };

        this.isUploading = false;
    }

    /**
     * Validate image file
     */
    validateFile(file) {
        // Check file type
        if (!this.options.allowedTypes.includes(file.type)) {
            const error = `Invalid file type. Allowed types: ${this.options.allowedTypes.join(', ')}`;
            if (this.options.onValidationError) {
                this.options.onValidationError(error);
            }
            return false;
        }

        // Check file size
        const fileSizeKb = file.size / 1024;
        if (fileSizeKb > this.options.maxSize) {
            const error = `File size exceeds maximum allowed size of ${this.options.maxSize}KB`;
            if (this.options.onValidationError) {
                this.options.onValidationError(error);
            }
            return false;
        }

        return true;
    }

    /**
     * Upload single image
     */
    async uploadFile(file) {
        if (!this.validateFile(file)) {
            return null;
        }

        const formData = new FormData();
        formData.append('image', file);
        formData.append('folder', this.options.folder);
        formData.append('sizes', JSON.stringify(this.options.sizes));

        try {
            this.isUploading = true;
            if (this.options.onUploadStart) {
                this.options.onUploadStart(file);
            }

            const response = await fetch('/api/images/upload', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Upload failed');
            }

            if (this.options.onUploadSuccess) {
                this.options.onUploadSuccess(data);
            }

            return data;
        } catch (error) {
            if (this.options.onUploadError) {
                this.options.onUploadError(error.message);
            }
            console.error('Image upload error:', error);
            return null;
        } finally {
            this.isUploading = false;
        }
    }

    /**
     * Upload multiple images
     */
    async uploadMultiple(files) {
        const results = [];
        for (const file of files) {
            const result = await this.uploadFile(file);
            if (result) {
                results.push(result);
            }
        }
        return results;
    }

    /**
     * Delete image
     */
    async deleteImage(path) {
        try {
            const response = await fetch(`/api/images/${encodeURIComponent(path)}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ path }),
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Delete failed');
            }

            return data;
        } catch (error) {
            console.error('Image delete error:', error);
            return null;
        }
    }

    /**
     * Generate preview URL from file
     */
    getPreviewUrl(file) {
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onload = (e) => resolve(e.target.result);
            reader.readAsDataURL(file);
        });
    }
}

/**
 * Dropzone Integration Helper
 */
class DropzoneImageUploader {
    constructor(dropzoneElement, options = {}) {
        this.uploader = new ImageUploader(options);
        this.dropzoneElement = dropzoneElement;
        this.setupDropzone();
    }

    setupDropzone() {
        this.dropzoneElement.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.dropzoneElement.classList.add('drag-over');
        });

        this.dropzoneElement.addEventListener('dragleave', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.dropzoneElement.classList.remove('drag-over');
        });

        this.dropzoneElement.addEventListener('drop', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.dropzoneElement.classList.remove('drag-over');

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                await this.handleFiles(files);
            }
        });

        // Handle file input clicks
        const fileInput = this.dropzoneElement.querySelector('input[type="file"]');
        if (fileInput) {
            fileInput.addEventListener('change', async (e) => {
                if (e.target.files.length > 0) {
                    await this.handleFiles(e.target.files);
                }
            });
        }
    }

    async handleFiles(files) {
        await this.uploader.uploadMultiple(Array.from(files));
    }
}

/**
 * Image Gallery Manager
 * For managing multiple images with reordering, deletion, etc.
 */
class ImageGalleryManager {
    constructor(containerElement, options = {}) {
        this.container = containerElement;
        this.uploader = new ImageUploader(options);
        this.images = [];
        this.options = options;
        this.init();
    }

    init() {
        this.render();
        this.setupDragAndDrop();
    }

    /**
     * Add image to gallery
     */
    addImage(imageData) {
        this.images.push(imageData);
        this.render();
        this.saveOrder();
    }

    /**
     * Remove image from gallery
     */
    async removeImage(index) {
        const image = this.images[index];
        if (image && await this.uploader.deleteImage(image.path)) {
            this.images.splice(index, 1);
            this.render();
            this.saveOrder();
        }
    }

    /**
     * Reorder images
     */
    reorderImages(newOrder) {
        this.images = newOrder;
        this.render();
        this.saveOrder();
    }

    /**
     * Save gallery order to hidden input
     */
    saveOrder() {
        const orderInput = this.container.querySelector('input[name="gallery_order"]');
        if (orderInput) {
            orderInput.value = JSON.stringify(this.images.map(img => img.path));
        }
    }

    /**
     * Render gallery
     */
    render() {
        const gallery = this.container.querySelector('.gallery-grid') || this.container;
        gallery.innerHTML = this.images.map((image, index) => `
            <div class="gallery-item" draggable="true" data-index="${index}">
                <img src="${image.url}" alt="Gallery image" class="gallery-image">
                <div class="gallery-overlay">
                    <button class="btn btn-sm btn-danger" onclick="window.galleryManager.removeImage(${index})">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
        `).join('');
    }

    /**
     * Setup drag and drop for reordering
     */
    setupDragAndDrop() {
        const gallery = this.container.querySelector('.gallery-grid') || this.container;
        let draggedIndex = null;

        gallery.addEventListener('dragstart', (e) => {
            const item = e.target.closest('.gallery-item');
            if (item) {
                draggedIndex = parseInt(item.dataset.index);
                item.classList.add('dragging');
            }
        });

        gallery.addEventListener('dragend', (e) => {
            e.target.closest('.gallery-item')?.classList.remove('dragging');
        });

        gallery.addEventListener('dragover', (e) => {
            e.preventDefault();
            const item = e.target.closest('.gallery-item');
            if (item && draggedIndex !== null) {
                item.classList.add('drag-over');
            }
        });

        gallery.addEventListener('dragleave', (e) => {
            e.target.closest('.gallery-item')?.classList.remove('drag-over');
        });

        gallery.addEventListener('drop', (e) => {
            e.preventDefault();
            const item = e.target.closest('.gallery-item');
            if (item && draggedIndex !== null) {
                const dropIndex = parseInt(item.dataset.index);
                const newImages = [...this.images];
                const [draggedImage] = newImages.splice(draggedIndex, 1);
                newImages.splice(dropIndex, 0, draggedImage);
                this.reorderImages(newImages);
            }
            gallery.querySelectorAll('.gallery-item').forEach(el => el.classList.remove('drag-over'));
        });
    }
}

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { ImageUploader, DropzoneImageUploader, ImageGalleryManager };
}
