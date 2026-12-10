@extends('layouts.app')

@section('content')
<article @php(post_class('h-entry'))>
  <div class="xl:divide-y xl:divide-gray-200 xl:dark:divide-gray-700">
    <header class="pt-6 xl:pb-6">
      <div class="space-y-1 text-center">
        <h1 class="text-3xl leading-9 font-extrabold tracking-tight text-gray-900 sm:text-4xl sm:leading-10 md:text-5xl md:leading-14 dark:text-gray-100">
          {!! the_title() !!}
        </h1>
        @php($tags = get_the_tags())
        @if($tags)
        <div class="gap-2 text-center mt-4 text-lead">
          @foreach($tags as $tag)
          <a class="text-primary-500 hover:text-primary-600 dark:hover:text-primary-400 mr-3 text-sm font-medium uppercase no-underline" href="{{ get_tag_link($tag->term_id) }}">
            {{ $tag->name }}
          </a>
          @endforeach
        </div>
        @endif
      </div>
    </header>
    <div class="flex flex-col gap-8 md:flex-row">
      @include('sections.archive-sidebar')

      <div class="min-w-0 flex-1">
        <nav aria-label="Fil d'Ariane" class="mb-8 flex items-center text-sm text-gray-500 dark:text-gray-400">
          <div class="inline-flex flex-wrap items-center gap-x-2 gap-y-1 rounded-lg border border-gray-200/80 bg-gray-50/80 px-3.5 py-2 dark:border-gray-800 dark:bg-gray-900/50 [&_a]:font-medium [&_a]:text-gray-600 [&_a]:transition-colors hover:[&_a]:text-gray-900 dark:[&_a]:text-gray-300 dark:hover:[&_a]:text-white [&_.breadcrumb_last]:font-semibold [&_.breadcrumb_last]:text-gray-900 dark:[&_.breadcrumb_last]:text-white">
  
         @if ( function_exists('yoast_breadcrumb') ) 
               {!! yoast_breadcrumb( '<p id="breadcrumbs">','</p>' ) !!}
          @endif
          </div>
        </nav>

        @if ( is_archive() )
        @if ( showArchiveDescription() )
        <div class="prose space-y-2">
          {!! category_description() !!}
        </div>
        @endif
        @endif
        @if (is_page() || !empty($page_content) && ! is_paged())
        <div class="prose space-y-2 mb-10">
          {!! $page_content ?? the_content() !!}
        </div>
        @endif
        @if (! have_posts())
        <x-alert type="warning">
          {!! __('Sorry, no results were found.', 'sage') !!}
        </x-alert>

        {!! get_search_form(false) !!}
        @endif
        <ul class="divide-y divide-gray-200 dark:divide-gray-800">
          @while(have_posts()) @php(the_post())
          @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
          @endwhile
        </ul>

        {!! get_the_posts_navigation() !!}
      </div>

    </div>
  </div>
</article>
@endsection