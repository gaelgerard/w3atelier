<footer class="dark:text-gray-300 py-12 px-6">
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

    <div>
      <h3 class="dark:text-white text-lg font-bold mb-4 uppercase tracking-wider">Expertise Web & WordPress</h3>
      <p class="text-sm leading-relaxed mb-4">
        Expert en création de site internet, je partage ici plus de 10 ans de retours d'expérience comme freelance Web WordPress
        et WooCommerce.
      </p>
      <div class="flex space-x-4 text-sm group">
        <a href="/a-propos/" class="no-underline group inline-flex items-center text-xs font-bold text-primary-500 hover:text-primary-300 transition-all">En savoir plus sur mon parcours <x-arrow /></a>
      </div>
    </div>

    <div>
      <h3 class="dark:text-white text-lg font-bold mb-4 uppercase tracking-wider">Ressources Web</h3>
      <x-category-list :show-count="false" exclude="inclassable" class="my-custom-class" />
    </div>

    <div>
      <h3 class="dark:text-white text-lg font-bold mb-4 uppercase tracking-wider">Articles Incontournables</h3>
      <x-featured-posts type="list" count="4" length="50" />
    </div>

    <div>
      <h3 class="dark:text-white text-lg font-bold mb-4 uppercase tracking-wider">Informations</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="/accompagnement/" class="hover:text-primary-400 transition-colors">Contactez-moi</a></li>
        <li><a href="/mentions-legales/" class="hover:text-primary-400 transition-colors">Mentions Légales</a></li>
        <li><a href="/politique-de-confidentialite/" class="hover:text-primary-400 transition-colors">Politique de Confidentialité</a></li>
        <li><a href="/mentions-legales/#cookies" class="hover:text-primary-400 transition-colors">Gestion des Cookies</a></li>
      </ul>
    </div>

  </div>

  <div class="mt-16 flex flex-col items-center">
    <div class="mb-3 flex space-x-4">
      <a class="text-sm text-gray-500 transition hover:text-gray-600" rel="noopener noreferrer" href="/accompagnement">
        <span class="sr-only">mail</span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="hover:text-primary-500 dark:hover:text-primary-400 fill-current text-gray-700 dark:text-gray-200 h-6 w-6">
          <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
          <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
        </svg>
      </a>
      <a class="text-sm text-gray-500 transition hover:text-gray-600" target="_blank" rel="noopener noreferrer" href="https://github.com/gaelgerard">
        <span class="sr-only">github</span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="hover:text-primary-500 dark:hover:text-primary-400 fill-current text-gray-700 dark:text-gray-200 h-6 w-6">
          <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"></path>
        </svg>
      </a> {{-- Lien StackOverflow --}}

      <a
        class="group text-gray-700 dark:text-gray-200 transition-colors"
        target="_blank"
        rel="noopener noreferrer"
        href="https://stackoverflow.com/users/3623080/gael"
        title="Mon profil StackOverflow">
        <span class="sr-only">Stack Overflow</span>
        <svg
          xmlns="http://www.w3.org/2000/svg"
          viewBox="0 0 24 24"
          class="h-6 w-6 fill-current group-hover:text-primary-500 transition-colors">
          <path d="M18.986 21.865v-6.404h2.134V24H1.844v-8.539h2.13v6.404h15.012zM6.111 19.731H16.85v-2.137H6.111v2.137zm.259-4.852l10.48 2.189.437-2.093-10.481-2.19-.436 2.094zm1.504-4.506l9.341 4.54.912-1.928-9.34-4.54-.913 1.928zm3.263-4.045l7.152 7.37 1.517-1.472-7.152-7.37-1.517 1.472zm5.342-3.153l-4.708 9.077 1.884.978 4.708-9.077-1.884-.978z" />
        </svg>
      </a>
      <a class="text-sm text-gray-500 transition hover:text-gray-600" target="_blank" rel="noopener noreferrer" href="https://www.linkedin.com/in/gael-gerard">
        <span class="sr-only">linkedin</span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="hover:text-primary-500 dark:hover:text-primary-400 fill-current text-gray-700 dark:text-gray-200 h-6 w-6">
          <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path>
        </svg>
      </a>
      <button
        type="button"
        class="search-form-button relative group flex" aria-label="{{ __('Open search', 'sage') }}">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          viewBox="0 0 512 512"
          style="width: 20px; height: 20px;"
          class="w-5 h-5 transition-transform group-hover:rotate-12 
                  fill-current ml-2 my-auto cursor-pointer
                  text-gray-700 dark:text-gray-200">
          <path d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z" />
        </svg>
        <!-- Infobulle (Tooltip) -->
        <span
          role="tooltip"
          class="pointer-events-none absolute top-full left-1/2 -translate-x-1/2 mt-2 z-50
           whitespace-nowrap rounded-md bg-gray-900 dark:bg-gray-100 
           px-2.5 py-1 text-xs font-medium text-white dark:text-gray-900 shadow-md
           opacity-0 invisible group-hover:opacity-100 group-hover:visible 
           group-focus-visible:opacity-100 group-focus-visible:visible
           transition-all duration-200">
          {{ __('Cliquer pour ouvrir la recherche', 'sage') }}
          <!-- Petite flèche vers le haut -->
          <span class="absolute bottom-full left-1/2 -translate-x-1/2 border-4 border-transparent border-b-gray-900 dark:border-b-gray-100"></span>
        </span>
      </button>
    </div>
    <div class="mb-2 flex flex-wrap items-center justify-center sm:justify-start gap-x-2 gap-y-1 text-sm text-gray-500 dark:text-gray-400 text-center sm:text-left">
      <div>
        <a class="break-words w-full hover:text-blue-500 sm:w-auto" href="/" target="_blank">Blog de Gaël GÉRARD</a>

      </div>
      <div> • </div>
      <div>© {{ date('Y') }} </div>
      <div class="hidden sm:block"> • </div>

      <a class="break-words w-full hover:text-blue-500 sm:w-auto" href="https://www.gaelgerard.com" target="_blank">gaelgerard.com</a>

      <p class="flex items-center justify-center gap-1 w-full sm:w-auto">
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone">
          <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
        </svg>
        <a href="tel:+33285523866" class="hover:text-blue-500 transition-colors no-underline">+33 (0)2 85 52 38 66</a>
      </p>
    </div>
    <div class="mb-8 text-sm text-gray-500 dark:text-gray-400">
      <a class="break-words" target="_blank" rel="noopener noreferrer" href="https://github.com/gaelgerard/w3atelier">WordPress Bedrock blog with Tailwind Theme</a>
    </div>
    @php(dynamic_sidebar('sidebar-footer'))
  </div>
</footer>
<footer class="content-info">
</footer>