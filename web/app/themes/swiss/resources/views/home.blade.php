@extends('layouts.app')

@section('content')
  <div class="swiss-container blog">
    <header class="page-header">
      <h1>Blog</h1>
    </header>
    
    <div class="swiss-posts-grid">
      @php($post_number = 1)
      @while(have_posts()) @php(the_post())
        <article class="swiss-post">
          <span class="swiss-post-number">{{ sprintf('%02d', $post_number++) }}</span>
          <h3 class="swiss-post-title">
            <a href="{{ get_permalink() }}">{!! get_the_title() !!}</a>
          </h3>
          <p class="swiss-post-excerpt">{{ get_the_excerpt() }}</p>
          <span class="swiss-post-date">{{ get_the_date('M j, Y') }}</span>
        </article>
      @endwhile
    </div>
    
    {!! get_the_posts_navigation() !!}
  </div>
@endsection
