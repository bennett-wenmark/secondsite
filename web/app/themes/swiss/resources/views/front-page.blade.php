@extends('layouts.app')

@section('content')
  <section class="swiss-hero">
    <div class="swiss-container">
      <div class="swiss-grid">
        <div class="swiss-hero-content">
          <h1 class="swiss-headline">Precision<br>through<br>simplicity</h1>
          <p class="swiss-lead">Swiss design principles applied to modern web experiences. Clarity, function, and purpose in every element.</p>
          <a href="/about" class="swiss-button">Explore</a>
        </div>
        <div class="swiss-hero-visual">
          <div class="swiss-grid-lines"></div>
        </div>
      </div>
    </div>
  </section>

  <section class="swiss-latest">
    <div class="swiss-container">
      <div class="swiss-section-header">
        <span class="swiss-label">Latest</span>
        <h2 class="swiss-section-title">Writings</h2>
      </div>
      
      @php
        $latest_posts = get_posts(['numberposts' => 3, 'post_status' => 'publish']);
      @endphp
      
      <div class="swiss-posts-grid">
        @foreach($latest_posts as $post)
          @php(setup_postdata($post))
          <article class="swiss-post">
            <span class="swiss-post-number">{{ sprintf('%02d', $loop->index + 1) }}</span>
            <h3 class="swiss-post-title">
              <a href="{{ get_permalink($post) }}">{{ get_the_title($post) }}</a>
            </h3>
            <p class="swiss-post-excerpt">{{ get_the_excerpt($post) }}</p>
            <span class="swiss-post-date">{{ get_the_date('M j, Y', $post) }}</span>
          </article>
          @php(wp_reset_postdata())
        @endforeach
      </div>
      
      <div class="swiss-view-all">
        <a href="/blog" class="swiss-link">View all articles →</a>
      </div>
    </div>
  </section>
@endsection
