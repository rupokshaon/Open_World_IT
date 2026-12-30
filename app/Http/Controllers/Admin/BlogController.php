<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Admin blog management.
 *
 * Images are saved directly inside public/uploads/blogs (no `php artisan storage:link` needed):
 *   - cover images:   public/uploads/blogs/<file>
 *   - editor images:  public/uploads/blogs/content/<file>
 * The `image` column stores the path relative to public/, e.g. "uploads/blogs/1735400000-ab12cd34.jpg".
 */
class BlogController extends Controller
{
    private const COVER_DIR   = 'uploads/blogs';
    private const CONTENT_DIR = 'uploads/blogs/content';
    private const IMAGE_RULE  = 'image|mimes:jpg,jpeg,png,webp,gif|max:2048';

    public function __construct()
    {
        $this->middleware('auth'); // protect admin
    }

    // 🔹 Show all blogs
    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    // 🔹 Create form
    public function create()
    {
        return view('admin.blogs.create');
    }

    // 🔹 Store blog
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'slug'    => 'nullable|string|max:255',
            'image'   => 'nullable|' . self::IMAGE_RULE,
            'excerpt' => 'nullable|string|max:255',
            'content' => 'required',
        ]);

        $data['slug'] = $this->makeUniqueSlug(
            ($data['slug'] ?? null) ?: Str::slug($data['title'])
        );

        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request->file('image'), self::COVER_DIR);
        }

        Blog::create($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog created successfully.');
    }

    // 🔹 Edit form
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    // 🔹 Update blog
    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'slug'    => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blogs', 'slug')->ignore($blog->id),
            ],
            'image'        => 'nullable|' . self::IMAGE_RULE,
            'remove_image' => 'nullable|boolean',
            'excerpt'      => 'nullable|string|max:255',
            'content'      => 'required',
        ]);

        $data['slug'] = $this->makeUniqueSlug(
            ($data['slug'] ?? null) ?: Str::slug($data['title']),
            $blog->id
        );

        if ($request->hasFile('image')) {
            // Replace the cover image
            $this->deleteImage($blog->image);
            $data['image'] = $this->saveImage($request->file('image'), self::COVER_DIR);
        } elseif ($request->boolean('remove_image')) {
            // Remove the cover image (the default placeholder will be shown)
            $this->deleteImage($blog->image);
            $data['image'] = null;
        }
        unset($data['remove_image']);

        // Delete editor images that were removed from the content
        $this->deleteUnusedContentImages($blog->content, $data['content']);

        $blog->update($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    // 🔹 Delete blog (and its images)
    public function destroy(Blog $blog)
    {
        $this->deleteImage($blog->image);
        $this->deleteUnusedContentImages($blog->content, '');

        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }

    // 🔹 Image upload from the rich text editor (TinyMCE)
    public function uploadImage(Request $request)
    {
        $request->validate(['file' => 'required|' . self::IMAGE_RULE]);

        $path = $this->saveImage($request->file('file'), self::CONTENT_DIR);

        // Root-relative URL so the post works on any domain (local and live).
        return response()->json(['location' => '/' . $path]);
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    /**
     * Move an uploaded image into public/<dir> and return its path relative to public/.
     */
    private function saveImage(UploadedFile $file, string $dir): string
    {
        $folder = public_path($dir);
        File::ensureDirectoryExists($folder, 0755);

        // Extension comes from the detected file type, not the user's file name.
        $name = time() . '-' . Str::lower(Str::random(10)) . '.' . $file->extension();
        $file->move($folder, $name);

        return $dir . '/' . $name;
    }

    /**
     * Delete an image previously saved by saveImage(). Paths outside uploads/blogs are ignored.
     */
    private function deleteImage(?string $path): void
    {
        if (!$path || !Str::startsWith($path, self::COVER_DIR . '/') || Str::contains($path, '..')) {
            return;
        }

        File::delete(public_path($path));
    }

    /**
     * Delete editor images that appear in the old content but not in the new content.
     */
    private function deleteUnusedContentImages(?string $oldContent, ?string $newContent): void
    {
        $removed = array_diff($this->contentImagePaths($oldContent), $this->contentImagePaths($newContent));

        foreach ($removed as $path) {
            $this->deleteImage($path);
        }
    }

    /**
     * Paths (relative to public/) of editor images used in a piece of HTML content.
     */
    private function contentImagePaths(?string $html): array
    {
        preg_match_all('#/(' . preg_quote(self::CONTENT_DIR, '#') . '/[A-Za-z0-9._-]+)#', (string) $html, $m);

        return array_unique($m[1]);
    }

    /**
     * Generate a unique slug.
     */
    private function makeUniqueSlug($slug, $ignoreId = null)
    {
        $base = Str::slug($slug) ?: uniqid(); // fallback if slug empty
        $candidate = $base;
        $i = 1;

        while (
            Blog::where('slug', $candidate)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base . '-' . $i++;
        }

        return $candidate;
    }
}
