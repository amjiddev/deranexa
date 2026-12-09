@props([
    'adSlot' => setting('adsense_slot_homepage', config('services.adsense.slots.homepage', config('services.adsense.ad_slot', ''))),
    'adClient' => setting('adsense_client_id', config('services.adsense.client_id', '')),
    'format' => 'auto',
    'fullWidthResponsive' => true,
    'style' => 'display:block'
])

{{-- Google AdSense Ad Unit --}}
@php
    $hasValidAdConfig = config('services.adsense.enabled', false)
        && preg_match('/^ca-pub-\d{16}$/', (string) $adClient)
        && preg_match('/^(?!0+$)\d{10,16}$/', (string) $adSlot);
@endphp

@if($hasValidAdConfig)
<div class="adsense-ad-wrapper">
    <ins class="adsbygoogle"
         style="{{ $style }}"
         data-ad-client="{{ $adClient }}"
         data-ad-slot="{{ $adSlot }}"
         data-ad-format="{{ $format }}"
         @if($fullWidthResponsive) data-full-width-responsive="true" @endif>
    </ins>
    
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>
</div>
@endif

<style>
    .adsense-ad-wrapper {
        width: 100%;
        display: block;
        text-align: center;
        margin: 0;
        padding: 0.5rem 0;
        min-height: 90px;
    }

    .adsense-ad-wrapper ins.adsbygoogle {
        display: inline-block !important;
        width: 100%;
        max-width: 728px;
        margin: 0 auto !important;
        padding: 0 !important;
    }
</style>
