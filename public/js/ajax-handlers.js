/**
 * DeraNexa - AJAX Request Handlers
 * Handles specific AJAX operations for contact forms, case study downloads, etc.
 */

// Case Study Download Handler
async function downloadCaseStudy(caseStudyId) {
    try {
        const button = event.target;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Downloading...';

        const response = await AjaxHelper.post(`/api/case-study/${caseStudyId}/download`, {});

        if (response.success || response.download_url) {
            showToast('Success', response.message || 'Download started!', 'success', 3000);
            // Trigger file download
            const link = document.createElement('a');
            link.href = response.download_url;
            link.download = response.filename || `case-study-${caseStudyId}.pdf`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    } catch (error) {
        showToast('Error', 'Failed to download case study. Please try again.', 'error');
        console.error('Download error:', error);
    } finally {
        const button = event.target;
        button.disabled = false;
        button.innerHTML = '<i class="fas fa-download me-2"></i>Download';
    }
}

// Portfolio Filter (for non-Livewire fallback)
async function filterPortfolioByCategory(categorySlug) {
    try {
        const container = document.querySelector('[data-portfolio-container]');
        if (!container) return;

        container.style.opacity = '0.5';
        container.style.pointerEvents = 'none';

        const response = await AjaxHelper.get(`/api/portfolio/category/${categorySlug}`);
        
        if (response.success) {
            // Render portfolio items
            renderPortfolioItems(response.portfolios, container);
        }
    } catch (error) {
        showToast('Error', 'Failed to filter portfolios', 'error');
        console.error('Filter error:', error);
    } finally {
        container.style.opacity = '1';
        container.style.pointerEvents = 'auto';
    }
}

// Render Portfolio Items
function renderPortfolioItems(portfolios, container) {
    const html = portfolios.map(portfolio => `
        <div class="col-lg-4 col-md-6">
            <div class="card-luxury portfolio-card" style="overflow: hidden; cursor: pointer;">
                ${portfolio.image ? `
                    <div style="position: relative; overflow: hidden; height: 250px;">
                        <img src="/storage/${portfolio.image}" alt="${portfolio.title}"
                             style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                    </div>
                ` : ''}
                <div style="padding: 1.5rem;">
                    <h5 style="color: var(--dn-text); margin-bottom: 0.5rem; font-family: 'Playfair Display';">
                        ${portfolio.title}
                    </h5>
                    <p style="color: var(--dn-text-muted); font-size: 0.95rem;">
                        ${portfolio.description.substring(0, 100)}...
                    </p>
                    <a href="/portfolio/${portfolio.slug}" class="btn btn-gold btn-sm">View Project</a>
                </div>
            </div>
        </div>
    `).join('');

    container.innerHTML = html;
}

// Blog Search (for non-Livewire fallback)
async function searchBlogs(query) {
    try {
        if (query.length < 2) {
            showToast('Info', 'Please enter at least 2 characters', 'info', 2000);
            return;
        }

        const container = document.querySelector('[data-blog-container]');
        if (!container) return;

        container.style.opacity = '0.5';
        const response = await AjaxHelper.get(`/api/blogs/search?q=${encodeURIComponent(query)}`);

        if (response.success) {
            renderBlogItems(response.blogs, container);
        }
    } catch (error) {
        showToast('Error', 'Search failed. Please try again.', 'error');
        console.error('Search error:', error);
    } finally {
        container.style.opacity = '1';
    }
}

// Render Blog Items
function renderBlogItems(blogs, container) {
    if (blogs.length === 0) {
        container.innerHTML = '<div class="alert alert-warning">No blogs found matching your search.</div>';
        return;
    }

    const html = blogs.map(blog => `
        <div class="col-12">
            <div class="card-luxury blog-card" style="display: flex; gap: 1.5rem; padding: 1.5rem;">
                ${blog.thumbnail ? `
                    <div style="flex: 0 0 200px; overflow: hidden; border-radius: 0.35rem;">
                        <img src="/storage/${blog.thumbnail}" alt="${blog.title}"
                             style="width: 100%; height: 150px; object-fit: cover;">
                    </div>
                ` : ''}
                <div style="flex: 1;">
                    <h5 style="color: var(--dn-text); margin-bottom: 0.75rem; font-family: 'Playfair Display';">
                        <a href="/blog/${blog.slug}" style="color: inherit; text-decoration: none;">
                            ${blog.title}
                        </a>
                    </h5>
                    <p style="color: var(--dn-text-muted); margin-bottom: 1rem;">
                        ${blog.description.substring(0, 150)}...
                    </p>
                    <a href="/blog/${blog.slug}" class="gold-accent" style="font-size: 0.9rem;">
                        Read More <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    `).join('');

    container.innerHTML = html;
}

// Contact Form with reCAPTCHA
async function submitContactForm(formElement) {
    try {
        FormValidator.validate(formElement);
        if (!formElement.checkValidity()) return;

        const button = formElement.querySelector('button[type="submit"]');
        const originalText = button.textContent;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';

        const formData = new FormData(formElement);
        const data = Object.fromEntries(formData.entries());

        // Get reCAPTCHA token
        const recaptchaToken = await grecaptcha.execute('{{ config("services.recaptcha.site_key") }}', {action: 'submit'});
        data['g-recaptcha-response'] = recaptchaToken;

        const response = await AjaxHelper.post('{{ route("contact.submit-contact") }}', data);

        if (response.success) {
            showToast('Success', response.message || 'Message sent successfully!', 'success', 4000);
            FormValidator.clearValidation(formElement);
            formElement.reset();
        }
    } catch (error) {
        console.error('Form submission error:', error);
    } finally {
        const button = formElement.querySelector('button[type="submit"]');
        button.disabled = false;
        button.textContent = 'Send Message';
    }
}

// File Upload with Progress
async function uploadFileWithProgress(fileInput, uploadUrl, onProgress) {
    try {
        const file = fileInput.files[0];
        if (!file) {
            showToast('Error', 'Please select a file', 'error');
            return;
        }

        const maxSize = 5 * 1024 * 1024; // 5MB
        if (file.size > maxSize) {
            showToast('Error', `File is too large. Max size: ${FileUploadHelper.formatFileSize(maxSize)}`, 'error');
            return;
        }

        const response = await FileUploadHelper.uploadFile(file, uploadUrl, {
            onProgress: (percent) => {
                if (onProgress) onProgress(percent);
                console.log(`Upload progress: ${percent}%`);
            }
        });

        return response;
    } catch (error) {
        showToast('Error', 'File upload failed', 'error');
        console.error('Upload error:', error);
    }
}

// Initialize AJAX handlers on document load
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to downloadable items
    document.querySelectorAll('[data-download-case-study]').forEach(element => {
        element.addEventListener('click', function(e) {
            e.preventDefault();
            downloadCaseStudy(this.dataset.downloadCaseStudy);
        });
    });

    // Add event listeners to filter buttons
    document.querySelectorAll('[data-filter-category]').forEach(element => {
        element.addEventListener('click', function(e) {
            e.preventDefault();
            filterPortfolioByCategory(this.dataset.filterCategory);
        });
    });

    // Add event listeners to contact forms
    document.querySelectorAll('[data-contact-form]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitContactForm(this);
        });
    });
});

// Export functions for use in inline scripts
window.downloadCaseStudy = downloadCaseStudy;
window.filterPortfolioByCategory = filterPortfolioByCategory;
window.searchBlogs = searchBlogs;
window.submitContactForm = submitContactForm;
window.uploadFileWithProgress = uploadFileWithProgress;
