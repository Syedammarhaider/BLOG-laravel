@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Hero Section -->
        <section id="home1" class="hero">
            <div class="container">
                <h1>Welcome to AMMAR Blog</h1>
                <p>Explore fresh ideas, learn Laravel the smart way, and level up your PHP skills with Ammar. Every post is written to help you code better and build with confidence.</p>
                <a href="#post1" class="btn-primary">BLOGS</a>
            </div>
        </section>

        <!-- ALL Posts -->
        <div id="all1" class="posts-dark-section">
            <h2 id="post1" class="section-title">All Posts</h2>
            <div class="featured-posts">
                @foreach ($post as $posts)
                    <div class="post-card">
                        <div class="post-image">
                            <img src="{{ $posts->image }}" alt="{{ $posts->post_title }}">
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <span>{{ $posts->created_at }}</span><br>
                                <span>{{ $posts->user_name }}</span><br>
                            </div>
                            <h3 class="post-title">{{ $posts->post_title }}</h3><br>
                            <p class="post-excerpt">{{ Str::limit($posts->description, 50) }}</p><br>
                            <a href="{{ route('fullpost', $posts->id) }}" class="read-more">Read More →</a><br>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection