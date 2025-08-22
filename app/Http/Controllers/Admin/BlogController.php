<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    // List blogs with pagination
    public function index()
    {
        $blogs = Blog::with(['category', 'tags'])->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    // Show the blog creation form
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.blogs.create', compact('categories', 'tags'));
    }

    // Show the blog edit form
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.blogs.edit', compact('blog', 'categories', 'tags'));
    }

    // Store a new blog
    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'required|string|unique:blogs,slug',
            'category_id'      => 'nullable|exists:categories,id',
            'meta_description' => 'nullable|string',
            'short_description'=> 'nullable|string',
            'publisher'        => 'nullable|string|max:255',
            'is_live'          => 'nullable|boolean',
            'tags'             => 'nullable|string', // comma-separated string for new blog
            'image'            => 'nullable|image|max:2048',
            'content'          => 'required|string',
        ]);

        $data = $request->only([
            'title',
            'slug',
            'category_id',
            'content',
            'meta_description',
            'short_description',
            'publisher',
            'is_live',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog = Blog::create($data);

        // Handle tags from comma-separated string
        if ($request->filled('tags')) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            $tagIds = [];

            foreach ($tagNames as $tagName) {
                $slug = Str::slug($tagName);
                $tag = Tag::firstOrCreate(
                    ['slug' => $slug],
                    ['name' => $tagName, 'slug' => $slug]
                );
                $tagIds[] = $tag->id;
            }

            $blog->tags()->sync($tagIds);
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully.');
    }

    // Update an existing blog
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'required|string|unique:blogs,slug,' . $blog->id,
            'category_id'      => 'nullable|exists:categories,id',
            'meta_description' => 'nullable|string',
            'short_description'=> 'nullable|string',
            'publisher'        => 'nullable|string|max:255',
            'is_live'          => 'nullable|boolean',
            'tags'             => 'nullable|array',      // array of tag IDs from multi-select
            'tags.*'           => 'exists:tags,id',
            'image'            => 'nullable|image|max:2048',
            'content'          => 'required|string',
        ]);

        $data = $request->only([
            'title',
            'slug',
            'category_id',
            'content',
            'meta_description',
            'short_description',
            'publisher',
            'is_live',
        ]);

        if ($request->hasFile('image')) {
            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        if ($request->filled('tags')) {
            // Sync existing tag IDs (no new tag creation here)
            $blog->tags()->sync($request->tags);
        } else {
            $blog->tags()->detach();
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully.');
    }

    // Delete a blog
    public function destroy(Blog $blog)
    {
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->tags()->detach();
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully.');
    }
}
