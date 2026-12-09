@props(['limit' => null, 'class' => ''])

@php
    $brands = \App\Models\BrandWeCarry::active()
        ->ordered()
        ->when($limit, fn($q) => $q->limit($limit))
        ->get();
@endphp

@if($brands->count() > 0)
<div class="brands-section {{ $class }}">
    <style>
        .brands-section {
            padding: 80px 20px;
        }

        .brands-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .brand-item {
            background: rgba(201, 169, 110, 0.08);
            border: 1px solid rgba(201, 169, 110, 0.3);
            border-radius: 0.5rem;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            min-height: 150px;
            text-decoration: none;
            color: inherit;
        }

        .brand-item:hover {
            border-color: #C9A96E;
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(201, 169, 110, 0.2);
        }

        .brand-item img {
            max-width: 100%;
            max-height: 80px;
            display: block;
            object-fit: contain;
        }

        .brand-item-no-logo {
            color: #C9A96E;
            font-weight: 600;
            text-align: center;
            font-size: 0.95rem;
        }

        .brand-item-static {
            cursor: default;
        }

        .brand-item-static:hover {
            border-color: rgba(201, 169, 110, 0.3);
            transform: none;
            box-shadow: none;
        }

        @media (max-width: 768px) {
            .brands-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 1rem;
            }

            .brand-item {
                min-height: 120px;
                padding: 1rem;
            }

            .brand-item img {
                max-height: 60px;
            }
        }
    </style>

    <div class="container">
        <div class="brands-grid">
            @foreach($brands as $brand)
                @if($brand->hasWebsite())
                <a href="{{ $brand->getBrandLink() }}" target="_blank" rel="noopener noreferrer" class="brand-item">
                    @if($brand->hasLogo())
                    <img loading="lazy" src="{{ $brand->getLogoUrl() }}" alt="{{ $brand->brand_name }}">
                    @else
                    <div class="brand-item-no-logo">{{ $brand->brand_name }}</div>
                    @endif
                </a>
                @else
                <div class="brand-item brand-item-static">
                    @if($brand->hasLogo())
                    <img loading="lazy" src="{{ $brand->getLogoUrl() }}" alt="{{ $brand->brand_name }}">
                    @else
                    <div class="brand-item-no-logo">{{ $brand->brand_name }}</div>
                    @endif
                </div>
                @endif
            @endforeach
        </div>
    </div>
</div>
@endif
