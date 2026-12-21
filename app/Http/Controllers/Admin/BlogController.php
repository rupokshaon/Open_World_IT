<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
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
            'image'   => 'nullable|image|max:2048',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required',
        ]);

        // Generate unique slug
        $data['slug'] = $this->makeUniqueSlug(
            $data['slug'] ?: Str::slug($data['title'])
        );

        // Handle image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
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
            'image'   => 'nullable|image|max:2048',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required',
        ]);

        // Update slug
        $data['slug'] = $this->makeUniqueSlug(
            $data['slug'] ?: Str::slug($data['title']),
            $blog->id
        );

        // Replace image if new uploaded
        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    // 🔹 Delete blog
    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }

    // 🔹 Helper to generate unique slug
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
