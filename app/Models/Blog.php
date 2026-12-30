<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = ['title','slug','image','excerpt','content'];

    /**
     * Image shown on the site: the uploaded image, or the default placeholder.
     * `image` holds a path relative to public/, e.g. "uploads/blogs/1735400000-ab12cd34.jpg".
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image
            ? asset($this->image)
            : asset('images/blogs/default.svg'));
    }

    /**
     * Image for social share previews (Facebook/LinkedIn/X cannot show SVG).
     */
    protected function shareImageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image
            ? asset($this->image)
            : asset('images/logo.png'));
    }

    /**
     * Short summary: the excerpt if one was written, otherwise the start of the content.
     */
    protected function summary(): Attribute
    {
        return Attribute::get(fn () => $this->excerpt
            ?: Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(
                preg_replace('/<[^>]+>/', ' $0 ', (string) $this->content) // keep words in separate tags apart
            )))), 160));
    }

    /**
     * Estimated reading time in minutes (about 200 words per minute).
     */
    protected function readingTime(): Attribute
    {
        return Attribute::get(fn () => max(1, (int) ceil(str_word_count(strip_tags((string) $this->content)) / 200)));
    }
}
