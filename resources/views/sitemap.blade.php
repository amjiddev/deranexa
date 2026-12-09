<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
        xmlns:mobile="http://www.google.com/schemas/sitemap-mobile/1.0">
@foreach($urls as $url)
    <url>
        <loc>{{ htmlspecialchars($url['url'], ENT_XML1, 'UTF-8') }}</loc>
        @if(!empty($url['lastmod']))
            <lastmod>{{ $url['lastmod'] }}</lastmod>
        @endif
        <changefreq>{{ $url['changefreq'] ?? 'weekly' }}</changefreq>
        <priority>{{ $url['priority'] ?? 0.5 }}</priority>
        @foreach($url['images'] ?? [] as $image)
            <image:image>
                <image:loc>{{ htmlspecialchars($image, ENT_XML1, 'UTF-8') }}</image:loc>
            </image:image>
        @endforeach
    </url>
@endforeach
</urlset>
