@props([
  'prevLabel' => __('Articles plus récents', 'sage'),
  'nextLabel' => __('Articles plus anciens', 'sage'),
])

@if (get_previous_posts_link() || get_next_posts_link())
  <nav {{ $attributes->merge(['class' => 'mt-12 border-t border-gray-200 pt-8 dark:border-gray-800']) }} aria-label="{{ __('Navigation des articles', 'sage') }}">
    <div class="flex items-center justify-between gap-4">
      {{-- Bouton Page précédente --}}
      <div class="flex-1">
        @if (get_previous_posts_link())
          <a
            href="{{ previous_posts(false) }}"
            class="group inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-xs transition-all hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 dark:border-gray-800 dark:bg-gray-900/60 dark:text-gray-300 dark:hover:border-gray-700 dark:hover:bg-gray-800 dark:hover:text-white"
          >
            <svg class="h-4 w-4 text-gray-400 transition-transform group-hover:-translate-x-0.5 group-hover:text-gray-600 dark:text-gray-500 dark:group-hover:text-gray-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
              <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
            </svg>
            <span>{{ $prevLabel }}</span>
          </a>
        @endif
      </div>

      {{-- Indicateur de page discret au centre --}}
      <span class="hidden text-xs font-medium text-gray-500 sm:inline-block dark:text-gray-400">
        Page {{ max(1, get_query_var('paged')) }} / {{ $GLOBALS['wp_query']->max_num_pages ?? 1 }}
      </span>

      {{-- Bouton Page suivante --}}
      <div class="flex flex-1 justify-end">
        @if (get_next_posts_link())
          <a
            href="{{ next_posts(0, false) }}"
            class="group inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-xs transition-all hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 dark:border-gray-800 dark:bg-gray-900/60 dark:text-gray-300 dark:hover:border-gray-700 dark:hover:bg-gray-800 dark:hover:text-white"
          >
            <span>{{ $nextLabel }}</span>
            <svg class="h-4 w-4 text-gray-400 transition-transform group-hover:translate-x-0.5 group-hover:text-gray-600 dark:text-gray-500 dark:group-hover:text-gray-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
              <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
            </svg>
          </a>
        @endif
      </div>
    </div>
  </nav>
@endif
