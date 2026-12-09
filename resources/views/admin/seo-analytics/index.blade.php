@extends('layouts.admin')

@section('title', 'SEO Analytics')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.settings.general.index') }}">Settings</a></li>
    <li class="breadcrumb-item active" aria-current="page">SEO Analytics</li>
@endsection

@section('content')
<div class="admin-page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-chart-line me-2"></i>SEO Analytics &amp; Tracking</h1>
        <p class="page-subtitle">Monitor on-page SEO readiness and open your search performance reports.</p>
    </div>
    <a href="{{ route('admin.settings.search-engine-verification.edit') }}" class="btn btn-gold">
        <i class="fas fa-link me-2"></i>Manage Search Tracking
    </a>
</div>

<div class="alert alert-info mb-4" role="status">
    <i class="fas fa-info-circle me-2"></i>
    This page reports SEO data stored on your website. Search clicks, impressions, and keyword rankings come from Google Search Console or Google Analytics and are not shown here unless those external accounts are connected.
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-dn p-4 h-100">
            <div class="text-muted small mb-2">Published SEO pages</div>
            <div class="h2 mb-0" style="color:var(--dn-gold)">{{ number_format($totalPages) }}</div>
            <div class="small text-muted mt-2">Blogs, services, and case studies</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-dn p-4 h-100">
            <div class="text-muted small mb-2">Metadata complete</div>
            <div class="h2 mb-0" style="color:#34d399">{{ number_format($completePages) }}</div>
            <div class="small text-muted mt-2">Have both a meta title and description</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-dn p-4 h-100">
            <div class="text-muted small mb-2">Needs metadata</div>
            <div class="h2 mb-0" style="color:{{ $pagesNeedingMetadata > 0 ? '#fbbf24' : '#34d399' }}">{{ number_format($pagesNeedingMetadata) }}</div>
            <div class="small text-muted mt-2">Published pages missing a title or description</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-dn p-4 h-100">
            <div class="text-muted small mb-2">Custom sitemap URLs</div>
            <div class="h2 mb-0" style="color:#60a5fa">{{ number_format($activeSitemapEntries) }}</div>
            <div class="small text-muted mt-2">Active entries, in addition to generated URLs</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card-dn p-4 h-100">
            <h2 class="h5 mb-3" style="color:var(--dn-gold)">On-page metadata coverage</h2>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Content type</th>
                            <th scope="col">Published</th>
                            <th scope="col">Complete</th>
                            <th scope="col">Missing titles</th>
                            <th scope="col">Missing descriptions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contentStats as $stat)
                            <tr>
                                <th scope="row">{{ $stat['label'] }}</th>
                                <td>{{ number_format($stat['total']) }}</td>
                                <td>{{ number_format($stat['complete']) }}</td>
                                <td>{{ number_format($stat['missing_titles']) }}</td>
                                <td>{{ number_format($stat['missing_descriptions']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-dn p-4 h-100">
            <h2 class="h5 mb-3" style="color:var(--dn-gold)">Technical SEO checks</h2>
            <ul class="list-unstyled mb-0">
                @foreach($technicalChecks as $check)
                    <li class="py-2 border-bottom border-secondary">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span>{{ $check['label'] }}</span>
                            @if(isset($check['url']))
                                <a href="{{ $check['url'] }}" target="_blank" rel="noopener" class="text-{{ $check['tone'] }}">
                                    {{ $check['status'] }}
                                </a>
                            @else
                                <span class="text-{{ $check['tone'] }}">{{ $check['status'] }}</span>
                            @endif
                            @if(isset($check['edit_url']))
                                <a href="{{ $check['edit_url'] }}" class="btn btn-sm btn-outline-light">Edit</a>
                            @endif
                        </div>
                        <small class="d-block text-muted mt-1">{{ $check['reason'] }}</small>
                    </li>
                @endforeach
            </ul>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="{{ route('admin.settings.search-engine-verification.edit') }}" class="btn btn-sm btn-outline-light">
                    <i class="fas fa-shield-alt me-1"></i>Verification settings
                </a>
                <a href="{{ route('admin.settings.robots.edit') }}" class="btn btn-sm btn-outline-light">
                    <i class="fas fa-robot me-1"></i>Robots.txt settings
                </a>
                <a href="{{ route('admin.sitemap.index') }}" class="btn btn-sm btn-outline-light">
                    <i class="fas fa-sitemap me-1"></i>Sitemap settings
                </a>
                <a href="{{ route('admin.settings.schema-markup.edit') }}" class="btn btn-sm btn-outline-light">
                    <i class="fas fa-code me-1"></i>Schema Markup
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-dn p-4 h-100">
            <h2 class="h5 mb-3" style="color:var(--dn-gold)">Pages needing attention</h2>
            @if($itemsNeedingAttention->isEmpty())
                <p class="text-success mb-0"><i class="fas fa-check-circle me-2"></i>All published content has a meta title and description.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Page</th>
                                <th scope="col">Missing</th>
                                <th scope="col"><span class="visually-hidden">Action</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($itemsNeedingAttention as $item)
                                <tr>
                                    <th scope="row">{{ $item['title'] }}</th>
                                    <td>{{ implode(', ', $item['issues']) }}</td>
                                    <td class="text-end">
                                        <a href="{{ $item['edit_url'] }}" class="btn btn-sm btn-outline-light">Fix</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-dn p-4 h-100">
            <h2 class="h5 mb-2" style="color:var(--dn-gold)">Search performance reports</h2>
            <p class="text-muted small">Open Google’s dashboards for real search and visitor metrics. Sign in with an account that has access to your site property.</p>
            <a href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light w-100 mb-2">
                <i class="fab fa-google me-2"></i>Open Google Search Console
            </a>
            <a href="https://analytics.google.com/analytics/web/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light w-100">
                <i class="fas fa-chart-bar me-2"></i>Open Google Analytics
            </a>
            <p class="text-muted small mt-3 mb-0">Search Console ownership verification is configured separately. Google Analytics visitor data is not currently imported into this dashboard.</p>
        </div>
    </div>
</div>
@endsection
