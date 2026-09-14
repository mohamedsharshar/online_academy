<?php

namespace App\Models;

use App\Enums\CourseStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    protected $fillable = [
        'uuid',
        'teacher_id',
        'grade_id',
        'subject_id',
        'category_id',
        'title',
        'slug',
        'short_description',
        'full_description',
        'requirements',
        'objectives',
        'level',
        'language',
        'duration_hours',
        'price',
        'discount',
        'is_free',
        'status',
        'thumbnail',
        'cover',
        'published_at',
        'is_featured',
        'seo_title',
        'seo_description',
        'meta_keywords',
    ];

    protected $casts = [
        'is_free' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'duration_hours' => 'decimal:1',
        'published_at' => 'datetime',
        'status' => CourseStatus::class,
    ];

    protected $appends = [
        'thumbnail_url',
        'cover_url',
        'display_image_url',
    ];

    // ─────────────────────────────────────
    // Accessors
    // ─────────────────────────────────────

    /**
     * Get the full URL for the thumbnail image.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->publicMediaUrl($this->thumbnail);
    }

    /**
     * Get the full URL for the cover image.
     */
    public function getCoverUrlAttribute(): ?string
    {
        return $this->publicMediaUrl($this->cover);
    }

    /**
     * Get the best available display image (cover first, then thumbnail).
     */
    public function getDisplayImageUrlAttribute(): ?string
    {
        return $this->cover_url ?? $this->thumbnail_url;
    }

    /**
     * Return a public-media URL only when its persisted file exists.
     *
     * This avoids emitting broken /storage URLs for records whose old upload
     * no longer exists on the persistent volume.
     */
    private function publicMediaUrl(?string $path): ?string
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Determine if the course currently has a valid discount.
     */
    public function getHasDiscountAttribute(): bool
    {
        return ! $this->is_free && (float) ($this->discount ?? 0) > 0 && (float) ($this->discount ?? 0) <= 100;
    }

    /**
     * Get the final selling price after applying discount percentage.
     */
    public function getFinalPriceAttribute(): float
    {
        if ($this->is_free) {
            return 0.0;
        }

        $price = (float) $this->price;
        $discount = (float) ($this->discount ?? 0);

        if ($discount > 0 && $discount <= 100) {
            return round($price - ($price * ($discount / 100)), 2);
        }

        return round($price, 2);
    }

    /**
     * Get the monetary amount saved by the discount.
     */
    public function getDiscountAmountAttribute(): float
    {
        if (! $this->has_discount) {
            return 0.0;
        }

        $price = (float) $this->price;
        $discount = (float) $this->discount;

        return round($price * ($discount / 100), 2);
    }

    /**
     * Get the formatted price string for display.
     */
    public function getFormattedPriceAttribute(): string
    {
        if ($this->is_free) {
            return 'مجاناً';
        }

        return number_format($this->final_price, 0).' ج.م';
    }

    // ─────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────

    /**
     * Scope: only published courses.
     */
    public function scopePublished($query)
    {
        return $query->where('status', CourseStatus::PUBLISHED);
    }

    /**
     * Scope: courses by a specific teacher (user_id).
     */
    public function scopeByTeacher($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    // ─────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────

    /**
     * The user (teacher) who owns this course.
     * Note: teacher_id references users.id (FK constrained on users table).
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sections()
    {
        return $this->hasMany(CourseSection::class);
    }

    public function lessons()
    {
        return $this->hasManyThrough(Lesson::class, CourseSection::class, 'course_id', 'section_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
