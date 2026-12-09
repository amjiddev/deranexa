/**
 * DeraNexa - Global JavaScript Application
 * Handles AJAX functionality, notifications, and UI interactions
 */

// Toast Notification System
class ToastManager {
    constructor() {
        this.container = this.createContainer();
    }

    createContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            pointer-events: none;
        `;
        document.body.appendChild(container);
        return container;
    }

    show(title, message, type = 'info', duration = 5000) {
        const toast = document.createElement('div');
        const bgColor = {
            'success': 'rgba(40, 167, 69, 0.1)',
            'error': 'rgba(220, 53, 69, 0.1)',
            'warning': 'rgba(255, 193, 7, 0.1)',
            'info': 'rgba(23, 162, 184, 0.1)'
        }[type] || 'rgba(23, 162, 184, 0.1)';

        const borderColor = {
            'success': 'rgba(40, 167, 69, 0.3)',
            'error': 'rgba(220, 53, 69, 0.3)',
            'warning': 'rgba(255, 193, 7, 0.3)',
            'info': 'rgba(23, 162, 184, 0.3)'
        }[type] || 'rgba(23, 162, 184, 0.3)';

        const textColor = {
            'success': '#28a745',
            'error': '#dc3545',
            'warning': '#ffc107',
            'info': '#17a2b8'
        }[type] || '#17a2b8';

        const icon = {
            'success': 'fa-check-circle',
            'error': 'fa-exclamation-circle',
            'warning': 'fa-info-circle',
            'info': 'fa-info-circle'
        }[type] || 'fa-info-circle';

        toast.style.cssText = `
            background-color: ${bgColor};
            border: 1px solid ${borderColor};
            border-radius: 0.35rem;
            padding: 1rem 1.5rem;
            margin-bottom: 1rem;
            color: ${textColor};
            font-family: 'Inter', sans-serif;
            pointer-events: auto;
            animation: slideIn 0.3s ease-out;
            min-width: 300px;
            max-width: 450px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        `;

        toast.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas ${icon}" style="font-size: 1.2rem;"></i>
                <div>
                    <strong>${title}</strong>
                    ${message ? `<div style="font-size: 0.9rem; margin-top: 0.25rem;">${message}</div>` : ''}
                </div>
                <button style="background: none; border: none; color: inherit; cursor: pointer; margin-left: auto; padding: 0; font-size: 1rem;" onclick="this.parentElement.parentElement.remove();">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

        this.container.appendChild(toast);

        // Auto-remove after duration
        if (duration > 0) {
            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }
    }
}

// Initialize toast manager globally
window.toastManager = new ToastManager();

// Global toast function
window.showToast = function(title, message, type = 'info', duration = 5000) {
    toastManager.show(title, message, type, duration);
};

// Add slide animations to document
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Form Validation
class FormValidator {
    static validate(form) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
        return form.checkValidity();
    }

    static validateField(field) {
        const form = field.closest('form');
        if (!form) return true;
        return field.checkValidity();
    }

    static clearValidation(form) {
        form.classList.remove('was-validated');
        form.querySelectorAll('.form-control, .form-select').forEach(field => {
            field.classList.remove('is-invalid', 'is-valid');
        });
    }
}

window.FormValidator = FormValidator;

// AJAX Helper Functions
class AjaxHelper {
    static async post(url, data = {}, options = {}) {
        const defaultOptions = {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            ...options
        };

        try {
            const response = await axios.post(url, data, defaultOptions);
            return response.data;
        } catch (error) {
            this.handleError(error);
            throw error;
        }
    }

    static async get(url, options = {}) {
        try {
            const response = await axios.get(url, options);
            return response.data;
        } catch (error) {
            this.handleError(error);
            throw error;
        }
    }

    static async put(url, data = {}, options = {}) {
        const defaultOptions = {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            ...options
        };

        try {
            const response = await axios.put(url, data, defaultOptions);
            return response.data;
        } catch (error) {
            this.handleError(error);
            throw error;
        }
    }

    static async delete(url, options = {}) {
        const defaultOptions = {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json',
            },
            ...options
        };

        try {
            const response = await axios.delete(url, defaultOptions);
            return response.data;
        } catch (error) {
            this.handleError(error);
            throw error;
        }
    }

    static handleError(error) {
        if (error.response) {
            const status = error.response.status;
            const data = error.response.data;

            if (status === 422) {
                // Validation errors
                const errors = data.errors || {};
                Object.keys(errors).forEach(field => {
                    const fieldElement = document.querySelector(`[name="${field}"]`);
                    if (fieldElement) {
                        fieldElement.classList.add('is-invalid');
                        const feedback = document.createElement('div');
                        feedback.className = 'invalid-feedback d-block';
                        feedback.style.color = '#dc3545';
                        feedback.textContent = errors[field][0];
                        fieldElement.parentElement.appendChild(feedback);
                    }
                });
                showToast('Validation Error', 'Please check the form and try again', 'error');
            } else if (status === 401) {
                showToast('Unauthorized', 'Please log in to continue', 'error');
                window.location.href = '/login';
            } else if (status === 403) {
                showToast('Forbidden', 'You do not have permission to perform this action', 'error');
            } else if (status >= 500) {
                showToast('Server Error', 'An error occurred. Please try again later', 'error');
            } else {
                showToast('Error', data.message || 'An error occurred', 'error');
            }
        } else if (error.request) {
            showToast('Connection Error', 'Could not connect to server. Please check your internet connection', 'error');
        } else {
            showToast('Error', error.message, 'error');
        }
    }
}

window.AjaxHelper = AjaxHelper;

// File Upload Helper
class FileUploadHelper {
    static async uploadFile(file, url, options = {}) {
        const formData = new FormData();
        formData.append('file', file);

        // Add additional fields from options
        Object.keys(options).forEach(key => {
            if (key !== 'onProgress') {
                formData.append(key, options[key]);
            }
        });

        try {
            const response = await axios.post(url, formData, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Content-Type': 'multipart/form-data',
                },
                onUploadProgress: (progressEvent) => {
                    const percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                    if (options.onProgress) {
                        options.onProgress(percentCompleted);
                    }
                },
            });
            return response.data;
        } catch (error) {
            AjaxHelper.handleError(error);
            throw error;
        }
    }

    static formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    static validateFile(file, maxSize, allowedTypes) {
        if (file.size > maxSize) {
            showToast('Error', `File is too large. Max size: ${this.formatFileSize(maxSize)}`, 'error');
            return false;
        }

        if (!allowedTypes.includes(file.type)) {
            showToast('Error', `File type not allowed. Allowed types: ${allowedTypes.join(', ')}`, 'error');
            return false;
        }

        return true;
    }
}

window.FileUploadHelper = FileUploadHelper;

// Portfolio Filter AJAX
window.filterPortfolio = async function(category) {
    try {
        showToast('Loading', 'Filtering portfolios...', 'info', 2000);
        // Livewire will handle the filtering
    } catch (error) {
        console.error('Portfolio filter error:', error);
    }
};

// Blog Search AJAX
window.searchBlogs = async function(query) {
    try {
        if (query.length < 2) return;
        // Livewire will handle the search
    } catch (error) {
        console.error('Blog search error:', error);
    }
};

// Case Study Download AJAX
window.downloadCaseStudy = async function(caseStudyId) {
    try {
        const response = await AjaxHelper.post(`/api/case-study/${caseStudyId}/download`, {});
        showToast('Success', 'Download started', 'success', 3000);
        // Trigger download
        window.location.href = response.download_url;
    } catch (error) {
        console.error('Case study download error:', error);
    }
};

// Newsletter Subscription AJAX (fallback for non-Livewire)
window.subscribeNewsletter = async function(formElement) {
    const email = formElement.querySelector('input[type="email"]').value;

    if (!email) {
        showToast('Error', 'Please enter your email', 'error');
        return;
    }

    try {
        const response = await AjaxHelper.post('/newsletter/subscribe', { email });
        showToast('Success', response.message || 'Thank you for subscribing!', 'success', 4000);
        formElement.reset();
    } catch (error) {
        console.error('Newsletter subscription error:', error);
    }
};

// Document Ready Events
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips if Bootstrap is available
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!this.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            this.classList.add('was-validated');
        }, false);
    });

    // Smooth scroll to anchors
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Service Worker for offline support (optional)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        // Uncomment to enable service worker
        // navigator.serviceWorker.register('/service-worker.js');
    });
}
