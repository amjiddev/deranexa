{{-- Reusable form card wrapper --}}
{{-- Usage: @include('admin.partials.form-card', ['title' => 'Details', 'icon' => 'fa-info']) --}}
<div class="form-card {{ $class ?? '' }}">
    @if(!empty($title))
    <div class="form-section-title">
        @if(!empty($icon))<i class="fas {{ $icon }} me-2"></i>@endif
        {{ $title }}
    </div>
    @endif
    {{ $slot }}
</div>
