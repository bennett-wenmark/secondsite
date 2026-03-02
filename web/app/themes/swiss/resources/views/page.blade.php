@extends('layouts.app')

@section('content')
  <div class="swiss-container">
    @while(have_posts()) @php(the_post())
      <header class="page-header">
        <h1>{!! get_the_title() !!}</h1>
      </header>
      <div class="entry-content">
        @php(the_content())
      </div>
    @endwhile
  </div>
@endsection
