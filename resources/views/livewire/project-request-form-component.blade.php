<div class="project-form-wrapper" style="background-color: #1a1a1a; border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 2rem;">
    {{-- Error Alert --}}
    @if ($errors->any())
        <div class="alert alert-danger mb-3" role="alert">
            <h5 class="alert-heading">
                <i class="fas fa-exclamation-circle me-2"></i>Validation Errors
            </h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="submit" class="needs-validation">
        <div class="row g-3">
            {{-- Company Name --}}
            <div class="col-md-6">
                <label for="company_name" class="form-label gold-accent">Company Name</label>
                <input 
                    type="text" 
                    class="form-control @error('company_name') is-invalid @enderror" 
                    id="company_name"
                    wire:model="company_name"
                    placeholder="Your Company"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                @error('company_name')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Contact Person --}}
            <div class="col-md-6">
                <label for="contact_person" class="form-label gold-accent">Contact Person</label>
                <input 
                    type="text" 
                    class="form-control @error('contact_person') is-invalid @enderror" 
                    id="contact_person"
                    wire:model="contact_person"
                    placeholder="John Doe"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                @error('contact_person')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="col-md-6">
                <label for="email" class="form-label gold-accent">Email Address</label>
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email"
                    wire:model="email"
                    placeholder="john@example.com"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                @error('email')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Phone --}}
            <div class="col-md-6">
                <label for="phone" class="form-label gold-accent">Phone Number</label>
                <input 
                    type="tel" 
                    class="form-control @error('phone') is-invalid @enderror" 
                    id="phone"
                    wire:model="phone"
                    placeholder="+1 (555) 123-4567"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                @error('phone')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Project Type --}}
            <div class="col-md-6">
                <label for="project_type" class="form-label gold-accent">Project Type</label>
                <select 
                    class="form-select @error('project_type') is-invalid @enderror" 
                    id="project_type"
                    wire:model="project_type"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                    <option value="">Select a project type</option>
                    <option value="website">Website Development</option>
                    <option value="mobile_app">Mobile App</option>
                    <option value="consulting">Consulting</option>
                    <option value="marketing">Digital Marketing</option>
                    <option value="other">Other</option>
                </select>
                @error('project_type')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Budget Range --}}
            <div class="col-md-6">
                <label for="budget_range" class="form-label gold-accent">Budget Range</label>
                <select 
                    class="form-select @error('budget_range') is-invalid @enderror" 
                    id="budget_range"
                    wire:model="budget_range"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                    <option value="">Select budget range</option>
                    <option value="low">$5,000 - $10,000</option>
                    <option value="medium">$10,000 - $50,000</option>
                    <option value="high">$50,000+</option>
                </select>
                @error('budget_range')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Timeline --}}
            <div class="col-12">
                <label for="timeline" class="form-label gold-accent">Project Timeline</label>
                <select 
                    class="form-select @error('timeline') is-invalid @enderror" 
                    id="timeline"
                    wire:model="timeline"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                    <option value="">Select timeline</option>
                    <option value="urgent">Urgent (ASAP)</option>
                    <option value="1_month">1 Month</option>
                    <option value="3_months">2-3 Months</option>
                    <option value="flexible">Flexible</option>
                </select>
                @error('timeline')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Project Description --}}
            <div class="col-12">
                <label for="project_description" class="form-label gold-accent">Project Description</label>
                <textarea 
                    class="form-control @error('project_description') is-invalid @enderror" 
                    id="project_description"
                    wire:model="project_description"
                    rows="6"
                    placeholder="Describe your project in detail..."
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text); resize: none;"></textarea>
                @error('project_description')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Attachment --}}
            <div class="col-12">
                <label for="attachment" class="form-label gold-accent">Attach Documents (Optional)</label>
                <input 
                    type="file" 
                    class="form-control @error('attachment') is-invalid @enderror" 
                    id="attachment"
                    wire:model="attachment"
                    accept=".pdf,.doc,.docx"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                <small style="color: var(--dn-text-muted);">Max 10MB (PDF, DOC, DOCX)</small>
                @error('attachment')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Submit Button --}}
            <div class="col-12">
                <button 
                    type="submit" 
                    class="btn btn-gold w-100"
                    wire:loading.attr="disabled"
                    :disabled="isSubmitting">
                    <span wire:loading.remove>
                        <i class="fas fa-send me-2"></i>Submit Project Request
                    </span>
                    <span wire:loading>
                        <i class="fas fa-spinner fa-spin me-2"></i>Submitting...
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Watch for Livewire validation errors
        Livewire.hook('commit.response', ({succeed, respond}) => {
            respond(() => {
                const errorAlert = document.querySelector('.project-form-wrapper .alert-danger');
                if (errorAlert && errorAlert.offsetParent !== null) {
                    const errorText = errorAlert.innerText || errorAlert.textContent;
                    if (errorText) {
                        showToast('Validation Error', errorText, 'error', 5000);
                    }
                }
            });
        });

        function resolveLivewireMessage(data, fallback) {
            if (typeof data === 'string') {
                return data;
            }
            if (Array.isArray(data)) {
                if (data[0] && data[0].message) {
                    return data[0].message;
                }
                if (typeof data[0] === 'string') {
                    return data[0];
                }
            }
            if (data && data.message) {
                return data.message;
            }
            return fallback;
        }

        Livewire.on('project-submitted', (data) => {
            const msg = resolveLivewireMessage(data, 'Project request submitted successfully!');
            showToast('Success', msg, 'success', 4000);
            setTimeout(() => location.reload(), 2000);
        });

        Livewire.on('project-error', (data) => {
            const msg = resolveLivewireMessage(data, 'Failed to submit project request');
            showToast('Error', msg, 'error', 4000);
        });
    });
</script>
@endpush