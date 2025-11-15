@extends('layouts.app')

@section('title', '博客文章列表')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>博客文章</h1>
            <a href="{{ route('posts.create') }}" class="btn btn-primary">写新文章</a>
        </div>

        <!-- 搜索表单 -->
        <form action="{{ route('posts.index') }}" method="GET" class="mb-4">
            <div class="input-group search-form">
                <input type="text" name="search" class="form-control" placeholder="搜索文章..." 
                       value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">搜索</button>
                @if(request('search'))
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-danger">清除</a>
                @endif
            </div>
        </form>

        @if($posts->count() > 0)
            @foreach($posts as $post)
                <div class="card post-card mb-4">
                    <div class="card-body">
                        <h2 class="card-title">
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none">
                                {{ $post->title }}
                            </a>
                        </h2>
                        
                        <div class="text-muted mb-2">
                            <small>发布于: {{ $post->published_at->format('Y年m月d日') }}</small>
                        </div>

                        @if($post->excerpt)
                            <p class="card-text">{{ $post->excerpt }}</p>
                        @else
                            <p class="card-text">{{ Str::limit(strip_tags($post->content), 200) }}</p>
                        @endif

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-outline-primary btn-sm">
                                阅读全文
                            </a>
                            <div>
                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-outline-secondary btn-sm">
                                    编辑
                                </a>
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                            onclick="return confirm('确定要删除这篇文章吗？')">
                                        删除
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- 分页 -->
            <div class="d-flex justify-content-center">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <h3>暂无文章</h3>
                <p class="text-muted">还没有发布任何博客文章。</p>
                <a href="{{ route('posts.create') }}" class="btn btn-primary">写第一篇文章</a>
            </div>
        @endif
    </div>
</div>
@endsection