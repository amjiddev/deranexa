/**
 * Global Confirmation Modal
 * Replaces all confirm() dialogs with centered Bootstrap modals
 */

(function() {
    'use strict';

    // Wait for DOM to be ready
    function initConfirmModal() {
        // Create modal HTML if it doesn't exist
        if (!document.getElementById('globalConfirmModal')) {
            const modalHTML = `
                <div class="modal fade" id="globalConfirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true" style="z-index: 99999 !important;">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="background: var(--dn-card-bg, #1a1a1a); border: 1px solid var(--dn-border, #333);">
                            <div class="modal-header" style="background: rgba(201, 169, 110, 0.05); border-bottom: 1px solid var(--dn-border, #333);">
                                <h5 class="modal-title" id="confirmModalLabel" style="color: var(--dn-text, #fff);">Confirm Action</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="color: var(--dn-text, #fff);">
                                <p id="confirmModalMessage" style="margin: 0; font-size: 1rem;"></p>
                            </div>
                            <div class="modal-footer" style="border-top: 1px solid var(--dn-border, #333);">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="confirmCancelBtn">Cancel</button>
                                <button type="button" class="btn btn-danger" id="confirmOkBtn">Confirm</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHTML);
        }

        const confirmModalElement = document.getElementById('globalConfirmModal');
        let globalConfirmModal = null;

        try {
            globalConfirmModal = new bootstrap.Modal(confirmModalElement, {
                backdrop: 'static',
                keyboard: false
            });
        } catch (e) {
            console.error('Bootstrap Modal not initialized:', e);
            return;
        }

        let userResponse = null;
        let isWaiting = false;

        // Override confirm function
        window.confirm = function(message) {
            userResponse = null;
            isWaiting = true;

            document.getElementById('confirmModalMessage').innerHTML = message;

            // Get fresh button references
            const okBtn = document.getElementById('confirmOkBtn');
            const cancelBtn = document.getElementById('confirmCancelBtn');

            if (!okBtn || !cancelBtn) {
                console.error('Confirm modal buttons not found');
                return false;
            }

            // Remove all listeners by cloning
            const newOkBtn = okBtn.cloneNode(true);
            const newCancelBtn = cancelBtn.cloneNode(true);
            okBtn.replaceWith(newOkBtn);
            cancelBtn.replaceWith(newCancelBtn);

            // Add new listeners
            newOkBtn.addEventListener('click', function() {
                userResponse = true;
                isWaiting = false;
                globalConfirmModal.hide();
            });

            newCancelBtn.addEventListener('click', function() {
                userResponse = false;
                isWaiting = false;
                globalConfirmModal.hide();
            });

            // Show modal
            globalConfirmModal.show();

            // Return true to let the caller handle async nature
            return true;
        };

        // ── Handle Delete Buttons ────────────────────────────────────────────
        document.addEventListener('click', function(e) {
            const deleteBtn = e.target.closest('.delete-btn');
            
            if (deleteBtn) {
                e.preventDefault();
                e.stopPropagation();
                
                const deleteUrl = deleteBtn.getAttribute('data-delete-url');
                if (!deleteUrl) {
                    console.error('No delete URL found');
                    return;
                }

                document.getElementById('confirmModalMessage').innerHTML = 'Delete this record? This cannot be undone.';

                const okBtn = document.getElementById('confirmOkBtn');
                const cancelBtn = document.getElementById('confirmCancelBtn');

                const newOkBtn = okBtn.cloneNode(true);
                const newCancelBtn = cancelBtn.cloneNode(true);
                okBtn.replaceWith(newOkBtn);
                cancelBtn.replaceWith(newCancelBtn);

                newOkBtn.addEventListener('click', function() {
                    globalConfirmModal.hide();
                    // Perform actual delete via AJAX
                    performDelete(deleteUrl);
                });

                newCancelBtn.addEventListener('click', function() {
                    globalConfirmModal.hide();
                });

                globalConfirmModal.show();
            }
        }, true);

        // Function to perform DELETE request
        function performDelete(url) {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            
            if (!token) {
                console.error('CSRF token not found');
                alert('Security error: CSRF token not found');
                return;
            }

            console.log('Sending DELETE request to:', url);

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                // Handle 404 separately to give better error message
                if (response.status === 404) {
                    throw new Error('Delete endpoint not found (404). The item may have already been deleted.');
                }
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                // Try to parse JSON, but some endpoints might not return JSON
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                } else {
                    return { success: true };
                }
            })
            .then(data => {
                console.log('Response data:', data);
                // Reload page after short delay
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            })
            .catch(error => {
                console.error('Delete error:', error);
                alert('Error deleting record: ' + error.message);
            });
        }

        // Intercept form submissions with onsubmit="return confirm(...)"
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const onsubmit = form.getAttribute('onsubmit');

            if (onsubmit && onsubmit.indexOf('confirm(') !== -1) {
                e.preventDefault();

                // Extract message from confirm call
                const messageMatch = onsubmit.match(/confirm\s*\(\s*['"](.*?)['"]\s*\)/);
                const message = messageMatch ? messageMatch[1] : 'Are you sure?';

                document.getElementById('confirmModalMessage').innerHTML = message;

                const okBtn = document.getElementById('confirmOkBtn');
                const cancelBtn = document.getElementById('confirmCancelBtn');

                const newOkBtn = okBtn.cloneNode(true);
                const newCancelBtn = cancelBtn.cloneNode(true);
                okBtn.replaceWith(newOkBtn);
                cancelBtn.replaceWith(newCancelBtn);

                newOkBtn.addEventListener('click', function() {
                    globalConfirmModal.hide();
                    form.removeAttribute('onsubmit');
                    form.submit();
                });

                newCancelBtn.addEventListener('click', function() {
                    globalConfirmModal.hide();
                });

                globalConfirmModal.show();
            }
        }, true);

        // Intercept onclick handlers
        document.addEventListener('click', function(e) {
            const element = e.target;
            const onclick = element.getAttribute('onclick');

            if (onclick && onclick.indexOf('confirm(') !== -1) {
                e.preventDefault();
                e.stopPropagation();

                // Extract message
                const messageMatch = onclick.match(/confirm\s*\(\s*['"](.*?)['"]\s*\)/);
                const message = messageMatch ? messageMatch[1] : 'Are you sure?';

                document.getElementById('confirmModalMessage').innerHTML = message;

                const okBtn = document.getElementById('confirmOkBtn');
                const cancelBtn = document.getElementById('confirmCancelBtn');

                const newOkBtn = okBtn.cloneNode(true);
                const newCancelBtn = cancelBtn.cloneNode(true);
                okBtn.replaceWith(newOkBtn);
                cancelBtn.replaceWith(newCancelBtn);

                newOkBtn.addEventListener('click', function() {
                    globalConfirmModal.hide();
                    // Execute the original action
                    const actionMatch = onclick.match(/confirm\([^)]*\)\s*(?:\?|&&)\s*(.+?)(?:\s*:|$)/);
                    if (actionMatch) {
                        const action = actionMatch[1].trim();
                        try {
                            eval(action);
                        } catch (err) {
                            console.error('Error executing action:', err);
                        }
                    }
                });

                newCancelBtn.addEventListener('click', function() {
                    globalConfirmModal.hide();
                });

                globalConfirmModal.show();
            }
        }, true);
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initConfirmModal);
    } else {
        initConfirmModal();
    }

    // Re-initialize on Livewire updates (for dynamic content)
    if (window.Livewire) {
        window.Livewire.on('navigated', initConfirmModal);
    }

})();
