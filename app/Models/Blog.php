<?php

namespace App\Models;

use App\Support\LlmsContentGenerator;
use Database\Factories\BlogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Blog extends Model
{
    /** @use HasFactory<BlogFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'content',
        'thumbnail',
        'hero_image',
        'author_id',
        'published_date',
        'meta_title',
        'meta_description',
        'tags',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tags'           => 'array',
            'published_date' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => LlmsContentGenerator::clearCache());
        static::deleted(fn () => LlmsContentGenerator::clearCache());
    }

    // ── Relationships ──────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_date')
                     ->where('published_date', '<=', now());
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('published_date');
    }

    public function scopeByCategory($query, $categorySlug)
    {
        return $query->whereHas('category', function ($q) use ($categorySlug) {
            $q->where('slug', $categorySlug);
        });
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('content', 'like', "%{$search}%")
                     ->orWhereJsonContains('tags', $search);
    }

    public function scopeFeatured($query)
    {
        return $query->published()->latest()->limit(5);
    }

    // ── Mutators ────────────────────────────────────────────────

    /**
     * Automatically generate slug from title if not provided.
     */
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        
        if (!isset($this->attributes['slug']) || empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value) . '-' . Str::random(5);
        }
    }

    // ── Methods ─────────────────────────────────────────────────

    /**
     * Get author display name.
     */
    public function getAuthorName(): ?string
    {
        return $this->author?->name ?? 'Unknown Author';
    }

    /**
     * Get the bio shown in the "About the Author" box on a blog post.
     *
     * Priority: the author's own bio (editable in Admin > Users > Edit) >
     * the approved bio for Muhammad Sohail Khan, Managing Director, who
     * authors the DeraNexa blog > the previous generic sentence.
     *
     * The Sohail Khan text below uses only verified facts (name, role,
     * what he writes about). No degree, experience or previous roles are
     * claimed — those were never confirmed.
     */
    public function getAuthorBio(): string
    {
        if (!empty($this->author?->bio)) {
            return $this->author->bio;
        }

        $authorName = $this->getAuthorName();

        if (stripos($authorName, 'Sohail Khan') !== false) {
            return 'Muhammad Sohail Khan is Managing Director of DeraNexa Technologies. He writes for DeraNexa about web development, SEO and digital marketing.';
        }

        return "This article was written by {$authorName}. Our team of experts shares insights and best practices to help you stay ahead.";
    }

    /**
     * Get formatted published date.
     */
    public function getPublishedDateFormatted(): ?string
    {
        return $this->published_date?->format('M d, Y') ?? null;
    }

    /**
     * Calculate estimated reading time in minutes.
     */
    public function getReadingTime(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $readingTimeMinutes = ceil($wordCount / 200); // Average 200 words per minute

        return max(1, $readingTimeMinutes);
    }

    /**
     * Get thumbnail URL.
     */
    public function getThumbnailUrl(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    /**
     * Get excerpt from content.
     */
    public function getExcerpt(int $limit = 150): string
    {
        $text = strip_tags($this->content);

        return Str::limit($text, $limit);
    }

    /**
     * Get related posts in same category.
     */
    public function getRelatedPosts(int $limit = 3)
    {
        return Blog::published()
            ->when($this->category_id, fn($q) => $q->where('category_id', $this->category_id))
            ->where('id', '!=', $this->id)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get parsed tags array.
     */
    public function getParsedTags(): array
    {
        return is_array($this->tags) ? $this->tags : [];
    }
}
