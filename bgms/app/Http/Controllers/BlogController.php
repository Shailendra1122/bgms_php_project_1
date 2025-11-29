<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->get();
        return view('blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'blog_name' => 'required',
            'blog_content' => 'required',
        ]);

        $blog = new Blog();
        $blog->blog_name = $request->blog_name;
        $blog->blog_content = $request->blog_content;
        $blog->blog_url = strtolower(str_replace(" ", "-", $request->blog_name));
        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }

    public function show($id)
    {
        $blog = Blog::findOrFail($id);
        return view('blogs.show', compact('blog'));
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'blog_name' => 'required',
            'blog_content' => 'required',
        ]);

        $blog = Blog::findOrFail($id);
        $blog->blog_name = $request->blog_name;
        $blog->blog_content = $request->blog_content;
        // Optionally update slug or keep it? The original code didn't seem to update it on edit, but let's update it to be consistent with create.
        $blog->blog_url = strtolower(str_replace(" ", "-", $request->blog_name));
        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully.');
    }
}
