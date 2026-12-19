@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Editorial Journal</span>
                <h2 class="ev-heading">Architecture &amp; Market Stories</h2>
                <p class="ev-subheading">Perspectives on design, neighborhoods, and real estate investment.</p>
            </div>

            <div class="row">
                <div class="col s12 m8">
                    @foreach($posts as $post)
                        @php
                            $postImg = (Storage::disk('public')->exists('posts/'.$post->image) && $post->image)
                                ? Storage::url('posts/'.$post->image)
                                : asset('frontend/images/real_estate.jpg');
                        @endphp
                        <article class="card ev-blog-list-card">
                            <div class="ev-blog-list-media">
                                <a href="{{ route('blog.show', $post->slug) }}">
                                    <img src="{{ $postImg }}" alt="{{ $post->title }}">
                                </a>
                            </div>
                            <div class="card-content ev-blog-body">
                                <div class="ev-blog-meta">
                                    <a href="{{ route('blog.author', $post->user->username) }}"><i class="material-icons">person</i> {{ $post->user->name }}</a>
                                    <span><i class="material-icons">schedule</i> {{ $post->created_at->diffForHumans() }}</span>
                                    <span><i class="material-icons">visibility</i> {{ $post->view_count }}</span>
                                    <a href="{{ route('blog.show', $post->slug) . '#comments' }}"><i class="material-icons">comment</i> {{ $post->comments_count }}</a>
                                </div>
                                <h3 class="ev-blog-title">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="ev-blog-excerpt">{{ str_limit(strip_tags($post->body), 180) }}</p>
                                <div class="ev-blog-footer-row">
                                    <div class="ev-blog-tags">
                                        @foreach($post->categories as $category)
                                            <a href="{{ route('blog.categories', $category->slug) }}" class="ev-tag-pill">{{ $category->name }}</a>
                                        @endforeach
                                        @foreach($post->tags as $tag)
                                            <a href="{{ route('blog.tags', $tag->slug) }}" class="ev-tag-pill ev-tag-subtle">#{{ $tag->name }}</a>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="ev-read-more">
                                        Read More <i class="material-icons">arrow_forward</i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <div class="m-t-30 m-b-30 center">
                        {{ $posts->appends(['month' => Request::get('month'), 'year' => Request::get('year')])->links() }}
                    </div>
                </div>

                <div class="col s12 m4">
                    @include('pages.blog.sidebar')
                </div>
            </div>
        </div>
    </section>

@endsection
