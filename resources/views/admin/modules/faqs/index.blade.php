@extends('layouts.admin')

@section('title', 'FAQ Management')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">FAQ Management</h1>
                    <p class="text-muted mb-0">Manage frequently asked questions</p>
                </div>
                <button type="button" class="btn btn-primary" onclick="openFaqModal()">
                    <i class="fas fa-plus me-2"></i>Add New FAQ
                </button>
            </div>
        </div>
    </div>

    <!-- FAQ List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="faqsTable">
                            <thead>
                                <tr>
                                    <th width="50">Order</th>
                                    <th width="50">ID</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th width="100">Status</th>
                                    <th width="150">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="faqsTableBody">
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="text-muted mt-2">Loading FAQs...</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Modal -->
<div class="modal fade" id="faqModal" tabindex="-1" aria-labelledby="faqModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="faqModalLabel">Add New FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="faqForm">
                <div class="modal-body">
                    <input type="hidden" id="faqId" name="faq_id">
                    
                    <div class="mb-3">
                        <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="question" name="question" required maxlength="1000">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="answer" class="form-label">Answer <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="answer" name="answer" rows="5" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="order" class="form-label">Order</label>
                        <input type="number" class="form-control" id="order" name="order" min="0" value="0">
                        <small class="form-text text-muted">Lower numbers appear first</small>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Save FAQ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View FAQ Modal -->
<div class="modal fade" id="viewFaqModal" tabindex="-1" aria-labelledby="viewFaqModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewFaqModalLabel">View FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="faq-question" id="viewFaqQuestion"></div>
                <div class="faq-answer" id="viewFaqAnswer"></div>
                <div class="faq-meta">
                    <div><strong>Status:</strong> <span id="viewFaqStatus"></span></div>
                    <div><strong>Order:</strong> <span id="viewFaqOrder"></span></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="editFromViewBtn">
                    <i class="fas fa-edit me-2"></i>Edit
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .draggable-row {
        cursor: move;
    }
    
    .draggable-row:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.35rem 0.65rem;
    }

    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    /* Table responsive with fixed column widths */
    #faqsTable {
        width: 100%;
        table-layout: fixed;
    }

    #faqsTable th,
    #faqsTable td {
        overflow: hidden;
        text-overflow: ellipsis;
        word-wrap: break-word;
        padding: 0.75rem !important;
    }

    #faqsTable th:nth-child(1),
    #faqsTable td:nth-child(1) {
        width: 60px;
        text-align: center;
    }

    #faqsTable th:nth-child(2),
    #faqsTable td:nth-child(2) {
        width: 40px;
        text-align: center;
    }

    #faqsTable th:nth-child(3),
    #faqsTable td:nth-child(3) {
        width: 30%;
        min-width: 120px;
    }

    #faqsTable th:nth-child(4),
    #faqsTable td:nth-child(4) {
        width: 35%;
        min-width: 150px;
    }

    #faqsTable th:nth-child(5),
    #faqsTable td:nth-child(5) {
        width: 80px;
        text-align: center;
    }

    #faqsTable th:nth-child(6),
    #faqsTable td:nth-child(6) {
        width: 120px;
        text-align: center;
    }

    .truncate-text {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: normal;
        line-height: 1.3;
        max-height: 2.6em;
    }

    /* CRITICAL: Complete modal fix for stacking context and visibility */
    
    /* Prevent parent stacking context issues */
    .admin-wrapper,
    .admin-main,
    .admin-content {
        position: static !important;
        transform: none !important;
        will-change: auto !important;
    }

    /* Modal must be above everything */
    #faqModal {
        position: fixed !important;
        z-index: 1070 !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        display: none !important;
        overflow: auto !important;
    }

    #faqModal.show {
        display: block !important;
        z-index: 1070 !important;
    }

    /* Modal dialog positioning */
    #faqModal .modal-dialog {
        z-index: 1070 !important;
        position: relative !important;
        width: auto !important;
        margin: 1.75rem auto !important;
        pointer-events: auto !important;
    }

    /* Modal backdrop */
    .modal-backdrop {
        z-index: 1060 !important;
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        background-color: rgba(0, 0, 0, 0.5) !important;
    }

    .modal-backdrop.show {
        z-index: 1060 !important;
        opacity: 1 !important;
        display: block !important;
    }

    /* Modal content - must be fully visible and interactive */
    #faqModal .modal-content {
        z-index: 1070 !important;
        opacity: 1 !important;
        filter: none !important;
        backdrop-filter: none !important;
        pointer-events: auto !important;
        background: var(--dn-card-bg);
        border: 1px solid var(--dn-border);
        box-shadow: 0 10px 50px rgba(0, 0, 0, 0.7) !important;
    }

    #faqModal .modal-header {
        border-bottom: 1px solid var(--dn-border);
        background: rgba(201, 169, 110, 0.05);
    }

    #faqModal .modal-footer {
        border-top: 1px solid var(--dn-border);
    }

    #faqModal .modal-body {
        color: var(--dn-text);
    }

    /* Form controls must be fully interactive */
    #faqModal .form-control,
    #faqModal .form-select,
    #faqModal textarea {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--dn-border);
        color: var(--dn-text);
        pointer-events: auto !important;
        cursor: text !important;
        z-index: 1070 !important;
    }

    #faqModal .form-control:focus,
    #faqModal .form-select:focus,
    #faqModal textarea:focus {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(201, 169, 110, 0.3);
        box-shadow: 0 0 0 0.2rem rgba(201, 169, 110, 0.15);
        outline: none;
    }

    #faqModal .form-check-input {
        pointer-events: auto !important;
        cursor: pointer !important;
        z-index: 1070 !important;
    }

    #faqModal .btn {
        pointer-events: auto !important;
        cursor: pointer !important;
        z-index: 1070 !important;
    }

    #faqModal .btn-close {
        pointer-events: auto !important;
        cursor: pointer !important;
        z-index: 1070 !important;
    }

    /* Form labels */
    #faqModal .form-label {
        color: var(--dn-text);
        font-weight: 600;
        z-index: 1070 !important;
    }

    /* View FAQ Modal Styles */
    #viewFaqModal {
        position: fixed !important;
        z-index: 1070 !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        display: none !important;
        overflow: auto !important;
    }

    #viewFaqModal.show {
        display: block !important;
        z-index: 1070 !important;
    }

    #viewFaqModal .modal-dialog {
        z-index: 1070 !important;
        position: relative !important;
        width: auto !important;
        margin: 1.75rem auto !important;
        pointer-events: auto !important;
    }

    #viewFaqModal .modal-content {
        z-index: 1070 !important;
        opacity: 1 !important;
        filter: none !important;
        backdrop-filter: none !important;
        pointer-events: auto !important;
        background: var(--dn-card-bg);
        border: 1px solid var(--dn-border);
        box-shadow: 0 10px 50px rgba(0, 0, 0, 0.7) !important;
    }

    #viewFaqModal .modal-header {
        border-bottom: 1px solid var(--dn-border);
        background: rgba(201, 169, 110, 0.05);
    }

    #viewFaqModal .modal-body {
        color: var(--dn-text);
        max-height: 70vh;
        overflow-y: auto;
    }

    #viewFaqModal .faq-question {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--dn-gold);
        margin-bottom: 1.5rem;
        border-bottom: 2px solid rgba(201, 169, 110, 0.2);
        padding-bottom: 1rem;
    }

    #viewFaqModal .faq-answer {
        font-size: 1rem;
        line-height: 1.6;
        color: var(--dn-text-muted);
    }

    #viewFaqModal .faq-answer p {
        margin-bottom: 1rem;
    }

    #viewFaqModal .faq-answer ul,
    #viewFaqModal .faq-answer ol {
        margin-bottom: 1rem;
        padding-left: 2rem;
    }

    #viewFaqModal .faq-meta {
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 1px solid var(--dn-border);
        font-size: 0.9rem;
        color: var(--dn-text-muted);
    }

    #viewFaqModal .btn {
        pointer-events: auto !important;
        cursor: pointer !important;
        z-index: 1070 !important;
    }
</style>
@endpush

@push('scripts')
<script>
let faqs = [];
let faqModal;
let isEditing = false;
let editingFaqId = null;

document.addEventListener('DOMContentLoaded', function() {
    const faqModalElement = document.getElementById('faqModal');
    
    if (!faqModalElement) {
        console.error('FAQ Modal element not found');
        return;
    }

    // CRITICAL: Move modal to body BEFORE initializing Bootstrap Modal
    // This ensures it's not confined to a stacking context
    if (faqModalElement.parentElement !== document.body) {
        console.log('Moving modal from parent to body');
        document.body.appendChild(faqModalElement);
    }

    // Initialize Bootstrap modal with proper options
    faqModal = new bootstrap.Modal(faqModalElement, {
        backdrop: 'static',  // Don't close on backdrop click
        keyboard: false      // Don't close on escape
    });

    // Initialize View FAQ Modal
    const viewFaqModalElement = document.getElementById('viewFaqModal');
    if (viewFaqModalElement) {
        if (viewFaqModalElement.parentElement !== document.body) {
            document.body.appendChild(viewFaqModalElement);
        }
        viewFaqModal = new bootstrap.Modal(viewFaqModalElement, {
            backdrop: 'static',
            keyboard: false
        });
    }

    // Setup edit from view button
    const editFromViewBtn = document.getElementById('editFromViewBtn');
    if (editFromViewBtn) {
        editFromViewBtn.addEventListener('click', function() {
            if (viewFaqModal) viewFaqModal.hide();
            const faq = faqs.find(f => f.id === editingFaqId);
            if (faq) {
                setTimeout(() => openFaqModal(faq), 300);
            }
        });
    }

    // FIX: Override Bootstrap's modal show behavior
    faqModalElement.addEventListener('show.bs.modal', function(e) {
        console.log('Modal show.bs.modal event triggered');
        
        // Immediately apply critical inline styles
        this.style.display = 'block';
        this.style.zIndex = '1070';
        this.style.position = 'fixed';
        this.style.top = '0';
        this.style.left = '0';
        this.style.width = '100%';
        this.style.height = '100%';
        this.style.overflow = 'auto';
        
        // Remove any problematic styles
        this.style.filter = 'none';
        this.style.opacity = '1';
        this.style.transform = 'none';
        
        // Apply styles to dialog
        const modalDialog = this.querySelector('.modal-dialog');
        if (modalDialog) {
            modalDialog.style.zIndex = '1070';
            modalDialog.style.position = 'relative';
            modalDialog.style.pointerEvents = 'auto';
        }
        
        // Apply styles to content
        const modalContent = this.querySelector('.modal-content');
        if (modalContent) {
            modalContent.style.zIndex = '1070';
            modalContent.style.opacity = '1';
            modalContent.style.filter = 'none';
            modalContent.style.pointerEvents = 'auto';
        }
        
        // Ensure all form inputs are interactive
        const formInputs = this.querySelectorAll('input, textarea, select, button');
        formInputs.forEach(input => {
            input.style.pointerEvents = 'auto';
            input.style.zIndex = '1070';
        });

        // Check for any existing backdrops and remove them
        const existingBackdrops = document.querySelectorAll('.modal-backdrop');
        existingBackdrops.forEach((backdrop, index) => {
            if (index > 0) {
                backdrop.remove(); // Remove duplicate backdrops
            }
        });
    });

    // FIX: Handle shown event
    faqModalElement.addEventListener('shown.bs.modal', function() {
        console.log('Modal shown.bs.modal event triggered');
        
        // Double-check styles after modal fully renders
        this.style.display = 'block';
        this.style.zIndex = '1070';
        
        // Focus first input if in add mode
        const questionInput = this.querySelector('#question');
        if (questionInput && !this.querySelector('#faqId').value) {
            setTimeout(() => questionInput.focus(), 100);
        }
    });

    // Load FAQs on page load
    loadFaqs();
    
    // Form submission
    document.getElementById('faqForm').addEventListener('submit', handleFormSubmit);

    console.log('FAQ module initialized');
});

async function loadFaqs() {
    try {
        const response = await fetch('{{ route("admin.modules.faqs.list") }}', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            faqs = data.data;
            renderFaqsTable();
        }
    } catch (error) {
        console.error('Error loading FAQs:', error);
        showAlert('Error loading FAQs', 'danger');
    }
}

function renderFaqsTable() {
    const tbody = document.getElementById('faqsTableBody');
    
    if (faqs.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No FAQs found. Click "Add New FAQ" to create one.</p>
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = faqs.map(faq => `
        <tr class="draggable-row" data-id="${faq.id}">
            <td>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-secondary" onclick="moveUp(${faq.id})" title="Move Up">
                        <i class="fas fa-arrow-up"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="moveDown(${faq.id})" title="Move Down">
                        <i class="fas fa-arrow-down"></i>
                    </button>
                </div>
            </td>
            <td>${faq.id}</td>
            <td><strong title="${escapeHtml(faq.question)}">${escapeHtml(faq.question)}</strong></td>
            <td><span class="truncate-text" title="${escapeHtml(stripTags(faq.answer))}">${escapeHtml(stripTags(faq.answer))}</span></td>
            <td>
                <span class="badge bg-${faq.is_active ? 'success' : 'secondary'}">
                    ${faq.is_active ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-info" onclick="viewFaq(${faq.id})" title="View">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="editFaq(${faq.id})" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="deleteFaq(${faq.id})" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function openFaqModal(faq = null) {
    isEditing = !!faq;
    editingFaqId = faq ? faq.id : null;
    
    const modalLabel = document.getElementById('faqModalLabel');
    const form = document.getElementById('faqForm');
    
    modalLabel.textContent = isEditing ? 'Edit FAQ' : 'Add New FAQ';
    form.reset();
    form.classList.remove('was-validated');
    
    if (faq) {
        document.getElementById('faqId').value = faq.id;
        document.getElementById('question').value = faq.question;
        document.getElementById('answer').value = faq.answer;
        document.getElementById('order').value = faq.order;
        document.getElementById('is_active').checked = faq.is_active;
    } else {
        document.getElementById('faqId').value = '';
        document.getElementById('order').value = faqs.length;
    }
    
    // Show the modal
    console.log('Opening modal for:', isEditing ? 'edit' : 'create');
    faqModal.show();
}

async function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    if (!form.checkValidity() === false) {
        e.stopPropagation();
    }
    
    form.classList.add('was-validated');
    
    if (!form.checkValidity()) {
        return;
    }
    
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    
    const formData = {
        question: document.getElementById('question').value.trim(),
        answer: document.getElementById('answer').value.trim(),
        order: parseInt(document.getElementById('order').value) || 0,
        is_active: document.getElementById('is_active').checked
    };
    
    try {
        const url = isEditing 
            ? `{{ route("admin.modules.faqs.index") }}/${editingFaqId}`
            : '{{ route("admin.modules.faqs.store") }}';
        
        const method = isEditing ? 'PUT' : 'POST';
        
        console.log(`${method} request to ${url}`, formData);
        
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert(data.message, 'success');
            // Hide modal after short delay to let user see success message
            setTimeout(() => {
                faqModal.hide();
                loadFaqs();
            }, 500);
        } else {
            showAlert(data.message || 'Error saving FAQ', 'danger');
        }
    } catch (error) {
        console.error('Error saving FAQ:', error);
        showAlert('Error saving FAQ: ' + error.message, 'danger');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
}

function editFaq(id) {
    const faq = faqs.find(f => f.id === id);
    if (faq) {
        console.log('Editing FAQ:', faq);
        openFaqModal(faq);
    } else {
        console.error('FAQ not found:', id);
    }
}

function viewFaq(id) {
    const faq = faqs.find(f => f.id === id);
    if (!faq) {
        console.error('FAQ not found:', id);
        return;
    }
    
    editingFaqId = id;
    
    document.getElementById('viewFaqQuestion').textContent = faq.question;
    document.getElementById('viewFaqAnswer').innerHTML = faq.answer;
    document.getElementById('viewFaqStatus').innerHTML = `<span class="badge bg-${faq.is_active ? 'success' : 'secondary'}">${faq.is_active ? 'Active' : 'Inactive'}</span>`;
    document.getElementById('viewFaqOrder').textContent = faq.order;
    
    if (viewFaqModal) {
        viewFaqModal.show();
    } else {
        console.error('View FAQ Modal not initialized');
    }
}

async function toggleFaq(id) {
    if (!confirm('Are you sure you want to toggle this FAQ status?')) {
        return;
    }
    
    try {
        const response = await fetch(`{{ route("admin.modules.faqs.index") }}/${id}/toggle`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert(data.message, 'success');
            await loadFaqs();
        }
    } catch (error) {
        console.error('Error toggling FAQ:', error);
        showAlert('Error toggling FAQ status', 'danger');
    }
}

async function deleteFaq(id) {
    if (!confirm('Are you sure you want to delete this FAQ? This action cannot be undone.')) {
        return;
    }
    
    try {
        const response = await fetch(`{{ route("admin.modules.faqs.index") }}/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert(data.message, 'success');
            await loadFaqs();
        }
    } catch (error) {
        console.error('Error deleting FAQ:', error);
        showAlert('Error deleting FAQ', 'danger');
    }
}

async function moveUp(id) {
    const index = faqs.findIndex(f => f.id === id);
    if (index <= 0) return;
    
    const faq = faqs[index];
    const prevFaq = faqs[index - 1];
    
    await reorderFaqs([
        { id: faq.id, order: prevFaq.order },
        { id: prevFaq.id, order: faq.order }
    ]);
}

async function moveDown(id) {
    const index = faqs.findIndex(f => f.id === id);
    if (index < 0 || index >= faqs.length - 1) return;
    
    const faq = faqs[index];
    const nextFaq = faqs[index + 1];
    
    await reorderFaqs([
        { id: faq.id, order: nextFaq.order },
        { id: nextFaq.id, order: faq.order }
    ]);
}

async function reorderFaqs(reorderData) {
    try {
        const response = await fetch('{{ route("admin.modules.faqs.reorder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ faqs: reorderData })
        });
        
        const data = await response.json();
        
        if (data.success) {
            await loadFaqs();
        }
    } catch (error) {
        console.error('Error reordering FAQs:', error);
        showAlert('Error reordering FAQs', 'danger');
    }
}

function showAlert(message, type = 'info') {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3" role="alert" style="z-index: 9999; min-width: 300px;">
            ${escapeHtml(message)}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = alertHtml;
    document.body.appendChild(tempDiv.firstElementChild);
    
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 4000);
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

function stripTags(html) {
    const tmp = document.createElement('DIV');
    tmp.innerHTML = html;
    return tmp.textContent || tmp.innerText || '';
}
</script>
@endpush
