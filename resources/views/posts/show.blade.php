@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <article>
            <header class="mb-4">
                <h1 class="fw-bold">{{ $post->title }}</h1>
                <div class="text-muted mb-3">
                    <small>发布于: {{ $post->published_at->format('Y年m月d日 H:i') }}</small>
                </div>
            </header>

            <div class="post-content mb-4">
                {!! nl2br(e($post->content)) !!}
            </div>

            <footer class="border-top pt-3">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
                        ← 返回博客列表
                    </a>
                    <div>
                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-outline-primary">
                            编辑文章
                        </a>
                    </div>
                </div>
            </footer>
        </article>
    </div>
</div>
@endsection