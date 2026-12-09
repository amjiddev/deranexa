@extends('layouts.admin')
@section('title', $blog->title)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.blog.index') }}">Blog</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($blog->title,40) }}</li>
@endsection
@push('styles')
<style>
    .blog-content {
        color: var(--dn-text);
        line-height: 1.8;
    }

    .blog-content p { margin-bottom: 1rem; }
    .blog-content h2 { color: #C9A96E; margin: 1.5rem 0 1rem 0; font-size: 1.5rem; }
    .blog-content h3 { color: #e8dcc8; margin: 1rem 0 0.5rem 0; font-size: 1.2rem; }
    .blog-content ul, .blog-content ol { margin-left: 2rem; margin-bottom: 1rem; }
    .blog-content li { margin-bottom: 0.5rem; }
    .blog-content img { max-width: 100%; height: auto; margin: 1rem 0; border-radius: 0.3rem; }
    .blog-content blockquote { border-left: 4px solid #C9A96E; padding-left: 1rem; margin: 1rem 0; color: #b8a898; font-style: italic; }
    .blog-content code { background: rgba(201, 169, 110, 0.1); color: #C9A96E; padding: 0.2rem 0.5rem; border-radius: 0.2rem; }
    .blog-content pre { background: rgba(0, 0, 0, 0.3); padding: 1rem; border-radius: 0.3rem; overflow-x: auto; margin: 1rem 0; }
</style>
@endpush
@section('content')
<div class="admin-page-header">
    <div class="page-title-group"><h1 class="page-title"><i class="fas fa-pen-alt me-2"></i>{{ $blog->title }}</h1></div>
    <div class="d-flex gap-2">
        @can('edit_blog')<a href="{{ route('admin.blog.edit',$blog) }}" class="btn btn-gold"><i class="fas fa-pen me-2"></i>Edit</a>@endcan
        <a href="{{ route('admin.blog.index') }}" class="btn btn-dn-dark"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-align-left me-2"></i>Content</div>
            <div class="blog-content">
                {!! $blog->content !!}
            </div>
        </div>
        
        @if($relatedPosts->count() > 0)
        <div class="form-card mt-4">
            <div class="form-section-title"><i class="fas fa-link me-2"></i>Related Posts</div>
            <div class="row g-2">
                @foreach($relatedPosts as $post)
                <div class="col-md-4">
                    <a href="{{ route('admin.blog.show', $post) }}" class="card-dn p-2" style="text-decoration: none; color: #e8dcc8; transition: all 0.3s ease; display: block; border: 1px solid rgba(201,169,110,0.3);">
                        <small style="color: #b8a898;">{{ $post->getPublishedDateFormatted() }}</small>
                        <div style="font-weight: 600; margin-top: 0.3rem;">{{ Str::limit($post->title, 50) }}</div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    <div class="col-lg-4">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-info-circle me-2"></i>Info</div>
            <table class="table table-dn mb-0" style="font-size:0.85rem;">
                <tr><td style="color:var(--dn-text-muted);border:none;">Status</td><td style="border:none;"><span class="status-badge status-{{ $blog->status }}">{{ ucfirst($blog->status) }}</span></td></tr>
                <tr><td style="color:var(--dn-text-muted);">Author</td><td>{{ $blog->author?->name ?? '—' }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Category</td><td>{{ $blog->category?->name ?? '—' }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Published</td><td>{{ $blog->published_date?->format('M d, Y') ?? '—' }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Created</td><td>{{ $blog->created_at?->format('M d, Y H:i') ?? '—' }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Reading Time</td><td>{{ $blog->getReadingTime() }} min</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Tags</td><td>
                    @if($blog->tags)@foreach($blog->tags as $tag)<span class="badge-gold me-1" style="font-size:0.65rem;">{{ $tag }}</span>@endforeach@else—@endif
                </td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
