<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // 显示博客文章列表（支持搜索和分页）
    public function index(Request $request)
    {
        $keyword = $request->get('search');
        
        $posts = Post::published()
                    ->when($keyword, function ($query) use ($keyword) {
                        return $query->search($keyword);
                    })
                    ->orderBy('published_at', 'desc')
                    ->paginate(5);

        return view('posts.index', compact('posts', 'keyword'));
    }

    // 显示创建文章表单
    public function create()
    {
        return view('posts.create');
    }

    // 存储新文章
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'excerpt' => 'nullable|max:500'
        ]);

        Post::create([
            'title' => $request->title,
            'content' => $request->input('content'),
            'excerpt' => $request->excerpt,
            'published' => true,
            'published_at' => now()
        ]);

        return redirect()->route('posts.index')
                         ->with('success', '文章创建成功！');
    }

    // 显示单篇文章
    public function show($slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        return view('posts.show', compact('post'));
    }

    // 显示编辑文章表单
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    // 更新文章
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'excerpt' => 'nullable|max:500'
        ]);

        $post = Post::findOrFail($id);
        $post->update([
            'title' => $request->title,
            'content' => $request->input('content'),
            'excerpt' => $request->excerpt
        ]);

        return redirect()->route('posts.index')
                         ->with('success', '文章更新成功！');
    }

    // 删除文章
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')
                         ->with('success', '文章删除成功！');
    }
}