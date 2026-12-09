<div class="setup-case-study-page">
    <div class="card-luxury" style="border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; overflow: hidden;">
        {{-- Header --}}
        <div style="background: linear-gradient(135deg, rgba(201, 169, 110, 0.1) 0%, rgba(201, 169, 110, 0.05) 100%); padding: 2rem; border-bottom: 1px solid rgba(201, 169, 110, 0.2);">
            <h3 style="color: var(--dn-gold); font-family: 'Playfair Display'; margin: 0; font-size: 1.75rem;">
                <i class="fas fa-briefcase" style="margin-right: 0.75rem;"></i>Case Studies Page Settings
            </h3>
            <p style="color: var(--dn-text-muted); margin: 0.5rem 0 0; font-size: 0.9rem;">
                Configure the hero section for your case studies page
            </p>
        </div>

        {{-- Content --}}
        <div style="padding: 2rem;">
            @if($message)
                <div class="alert alert-success" style="background-color: rgba(76, 175, 80, 0.1); border: 1px solid rgba(76, 175, 80, 0.3); color: #4caf50; border-radius: 0.35rem; padding: 1rem; margin-bottom: 1.5rem;">
                    <i class="fas fa-check-circle me-2"></i>{{ $message }}
                </div>
            @endif

            <form wire:submit="saveSettings">
                {{-- Hero Title --}}
                <div class="mb-4">
                    <label style="display: block; color: var(--dn-gold); font-weight: 600; margin-bottom: 0.5rem;">
                        <i class="fas fa-heading me-2"></i>Hero Section Title
                    </label>
                    <input 
                        type="text" 
                        wire:model="hero_title"
                        placeholder="e.g., Case Studies"
                        style="width: 100%; padding: 0.75rem; background-color: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.35rem; color: var(--dn-text); font-size: 1rem; transition: all 0.3s ease;"
                        @focus="this.style.borderColor = 'var(--dn-gold)'; this.style.backgroundColor = 'rgba(201, 169, 110, 0.1)';"
                        @blur="this.style.borderColor = 'rgba(201, 169, 110, 0.2)'; this.style.backgroundColor = 'rgba(201, 169, 110, 0.05)';"
                    >
                    @error('hero_title')
                        <span style="color: #f44336; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Hero Description --}}
                <div class="mb-4">
                    <label style="display: block; color: var(--dn-gold); font-weight: 600; margin-bottom: 0.5rem;">
                        <i class="fas fa-align-left me-2"></i>Hero Section Description
                    </label>
                    <textarea 
                        wire:model="hero_description"
                        placeholder="e.g., In-depth analysis of our successful projects"
                        rows="3"
                        style="width: 100%; padding: 0.75rem; background-color: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.35rem; color: var(--dn-text); font-size: 1rem; transition: all 0.3s ease; resize: vertical;"
                        @focus="this.style.borderColor = 'var(--dn-gold)'; this.style.backgroundColor = 'rgba(201, 169, 110, 0.1)';"
                        @blur="this.style.borderColor = 'rgba(201, 169, 110, 0.2)'; this.style.backgroundColor = 'rgba(201, 169, 110, 0.05)';"
                    ></textarea>
                    @error('hero_description')
                        <span style="color: #f44336; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Hero Image --}}
                <div class="mb-4">
                    <label style="display: block; color: var(--dn-gold); font-weight: 600; margin-bottom: 0.5rem;">
                        <i class="fas fa-image me-2"></i>Hero Section Background Image
                    </label>
                    
                    {{-- Current Image Preview --}}
                    @if($hero_image)
                        <div style="margin-bottom: 1rem;">
                            <p style="color: var(--dn-text-muted); font-size: 0.85rem; margin-bottom: 0.5rem;">Current Image:</p>
                            <div style="position: relative; width: 100%; max-width: 300px; border-radius: 0.35rem; overflow: hidden; border: 1px solid rgba(201, 169, 110, 0.2);">
                                <img loading="lazy" src="{{ asset('storage/' . $hero_image) }}" alt="Current hero image" style="width: 100%; height: auto; display: block;">
                                <button 
                                    type="button"
                                    wire:click="removeImage"
                                    style="position: absolute; top: 0.5rem; right: 0.5rem; background-color: rgba(244, 67, 54, 0.9); color: white; border: none; padding: 0.5rem 1rem; border-radius: 0.25rem; cursor: pointer; font-size: 0.85rem; transition: all 0.3s ease;"
                                    @mouseover="this.style.backgroundColor = 'rgba(244, 67, 54, 1)';"
                                    @mouseout="this.style.backgroundColor = 'rgba(244, 67, 54, 0.9)';">
                                    <i class="fas fa-trash me-1"></i>Remove
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- File Input --}}
                    <div style="margin-bottom: 1rem;">
                        <input 
                            type="file"
                            wire:model="hero_image_new"
                            accept="image/*"
                            style="display: block; width: 100%; padding: 0.75rem; background-color: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.35rem; color: var(--dn-text); cursor: pointer; transition: all 0.3s ease;"
                            @change="this.style.borderColor = 'rgba(201, 169, 110, 0.2)'; this.style.backgroundColor = 'rgba(201, 169, 110, 0.05)';"
                            @focus="this.style.borderColor = 'var(--dn-gold)'; this.style.backgroundColor = 'rgba(201, 169, 110, 0.1)';"
                            @blur="this.style.borderColor = 'rgba(201, 169, 110, 0.2)'; this.style.backgroundColor = 'rgba(201, 169, 110, 0.05)';"
                        >
                        <p style="color: var(--dn-text-muted); margin-top: 0.5rem; font-size: 0.85rem;">
                            <i class="fas fa-info-circle me-1"></i>Supported formats: PNG, JPG, GIF (Max 5MB)
                        </p>
                    </div>

                    {{-- Image Preview --}}
                    @if($hero_image_new)
                        <div style="margin-top: 1rem;">
                            <p style="color: var(--dn-text-muted); font-size: 0.85rem; margin-bottom: 0.5rem;">New Image Preview:</p>
                            <img loading="lazy" src="{{ $hero_image_new->temporaryUrl() }}" alt="New hero image" style="max-width: 300px; border-radius: 0.35rem; border: 1px solid rgba(201, 169, 110, 0.2);">
                        </div>
                    @endif

                    @error('hero_image_new')
                        <span style="color: #f44336; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Mobile Hero Image --}}
                <div class="mb-4">
                    <label style="display: block; color: var(--dn-gold); font-weight: 600; margin-bottom: 0.5rem;">
                        <i class="fas fa-mobile-alt me-2"></i>Mobile Hero Image (phones/tablets)
                    </label>

                    {{-- Current Image Preview --}}
                    @if($hero_mobile_image)
                        <div style="margin-bottom: 1rem;">
                            <p style="color: var(--dn-text-muted); font-size: 0.85rem; margin-bottom: 0.5rem;">Current Mobile Image:</p>
                            <div style="position: relative; width: 100%; max-width: 300px; border-radius: 0.35rem; overflow: hidden; border: 1px solid rgba(201, 169, 110, 0.2);">
                                <img loading="lazy" src="{{ asset('storage/' . $hero_mobile_image) }}" alt="Current mobile hero image" style="width: 100%; height: auto; display: block;">
                                <button
                                    type="button"
                                    wire:click="removeMobileImage"
                                    style="position: absolute; top: 0.5rem; right: 0.5rem; background-color: rgba(244, 67, 54, 0.9); color: white; border: none; padding: 0.5rem 1rem; border-radius: 0.25rem; cursor: pointer; font-size: 0.85rem;">
                                    <i class="fas fa-trash me-1"></i>Remove
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- File Input --}}
                    <div style="margin-bottom: 1rem;">
                        <input
                            type="file"
                            wire:model="hero_mobile_image_new"
                            accept="image/*"
                            style="display: block; width: 100%; padding: 0.75rem; background-color: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.35rem; color: var(--dn-text); cursor: pointer;"
                        >
                        <p style="color: var(--dn-text-muted); margin-top: 0.5rem; font-size: 0.85rem;">
                            <i class="fas fa-info-circle me-1"></i>Portrait 900x1350 recommended. Shown on screens up to 768px; if empty, the desktop image is used. Supported formats: PNG, JPG, GIF (Max 5MB)
                        </p>
                    </div>

                    {{-- Image Preview --}}
                    @if($hero_mobile_image_new)
                        <div style="margin-top: 1rem;">
                            <p style="color: var(--dn-text-muted); font-size: 0.85rem; margin-bottom: 0.5rem;">New Mobile Image Preview:</p>
                            <img loading="lazy" src="{{ $hero_mobile_image_new->temporaryUrl() }}" alt="New mobile hero image" style="max-width: 300px; border-radius: 0.35rem; border: 1px solid rgba(201, 169, 110, 0.2);">
                        </div>
                    @endif

                    @error('hero_mobile_image_new')
                        <span style="color: #f44336; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Save Button --}}
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button 
                        type="submit"
                        style="padding: 0.75rem 2rem; background-color: var(--dn-gold); color: var(--dn-dark); border: none; border-radius: 0.35rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 1rem;"
                        @mouseover="this.style.opacity = '0.85';"
                        @mouseout="this.style.opacity = '1';">
                        <i class="fas fa-save me-2"></i>Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .setup-case-study-page {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    input[type="file"] {
        cursor: pointer;
    }

    input[type="file"]::-webkit-file-upload-button {
        background-color: var(--dn-gold);
        color: var(--dn-dark);
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 0.25rem;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    input[type="file"]::-webkit-file-upload-button:hover {
        opacity: 0.85;
    }
</style>
@endpush
