<article @php(post_class('swiss-single-post'))>
  <header class="swiss-single-header">
    <div class="swiss-container">
      <span class="swiss-post-number">{{ sprintf('%02d', get_the_ID() % 100) }}</span>
      <h1 class="swiss-single-title">
        {!! $title !!}
      </h1>
      <div class="swiss-single-meta">
        <time class="swiss-post-date" datetime="{{ get_post_time('c', true) }}">
          {{ get_the_date('M j, Y') }}
        </time>
        <span class="swiss-meta-separator">—</span>
        <span class="swiss-author">{{ get_the_author() }}</span>
      </div>
    </div>
  </header>

  <div class="swiss-container">
    <div class="swiss-single-content">
      @php(the_content())
    </div>

    @if ($pagination())
      <nav class="swiss-pagination" aria-label="Page">
        {!! $pagination !!}
      </nav>
    @endif

    <section class="swiss-comments">
      @php(comments_template())
    </section>
  </div>
</article>
