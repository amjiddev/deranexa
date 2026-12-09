<div class="contact-form-wrapper" style="background-color: #1a1a1a; border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 2rem;">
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
            {{-- Name Field --}}
            <div class="col-md-6">
                <label for="name" class="form-label gold-accent">Full Name</label>
                <input 
                    type="text" 
                    class="form-control @error('form.name') is-invalid @enderror" 
                    id="name"
                    wire:model="form.name"
                    placeholder="John Doe"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                @error('form.name')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email Field --}}
            <div class="col-md-6">
                <label for="email" class="form-label gold-accent">Email Address</label>
                <input 
                    type="email" 
                    class="form-control @error('form.email') is-invalid @enderror" 
                    id="email"
                    wire:model="form.email"
                    placeholder="john@example.com"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                @error('form.email')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Phone Field --}}
            <div class="col-md-6">
                <label for="phone" class="form-label gold-accent">Phone Number</label>
                <input 
                    type="tel" 
                    class="form-control @error('form.phone') is-invalid @enderror" 
                    id="phone"
                    wire:model="form.phone"
                    placeholder="+1 (555) 123-4567"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                @error('form.phone')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- File Attachment --}}
            <div class="col-md-6">
                <label for="attachment" class="form-label gold-accent">Attachment (Optional)</label>
                <input 
                    type="file" 
                    class="form-control @error('form.attachment') is-invalid @enderror" 
                    id="attachment"
                    wire:model="form.attachment"
                    accept=".pdf,.doc,.docx,.txt"
                    @change="$wire.form.has_file = true"
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                <small style="color: var(--dn-text-muted);">Max 5MB (PDF, DOC, DOCX, TXT)</small>
                @error('form.attachment')
                    <div class="invalid-feedback d-block" style="color: #dc3545;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Message Field --}}
            <div class="col-12">
                <label for="message" class="form-label gold-accent">Message</label>
                <textarea 
                    class="form-control @error('form.message') is-invalid @enderror" 
                    id="message"
                    wire:model="form.message"
                    rows="6"
                    placeholder="Tell us about your inquiry..."
                    style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text); resize: none;"></textarea>
                @error('form.message')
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
                        <i class="fas fa-paper-plane me-2"></i>Send Message
                    </span>
                    <span wire:loading>
                        <i class="fas fa-spinner fa-spin me-2"></i>Sending...
                    </span>
                </button>
            </div>
        </div>
    </form>

    {{-- File Upload Progress --}}
    <div wire:loading.delay wire:target="form.attachment" class="mt-3">
        <div class="progress" style="height: 5px;">
            <div class="progress-bar" role="progressbar" style="width: 100%; background-color: var(--dn-gold);" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
        <small style="color: var(--dn-text-muted);">Uploading file...</small>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Watch for Livewire validation errors
        Livewire.hook('commit.response', ({succeed, respond}) => {
            respond(() => {
                const errorAlert = document.querySelector('.contact-form-wrapper .alert-danger');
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

        Livewire.on('contact-submitted', (data) => {
            const msg = resolveLivewireMessage(data, 'Your message has been sent successfully!');
            showToast('Success', msg, 'success', 4000);
            setTimeout(() => location.reload(), 2000);
        });

        Livewire.on('contact-error', (data) => {
            const msg = resolveLivewireMessage(data, 'Failed to send message');
            showToast('Error', msg, 'error', 4000);
        });
    });
</script>
@endpush
