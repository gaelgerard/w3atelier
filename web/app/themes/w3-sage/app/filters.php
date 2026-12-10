<?php

/**
 * Theme filters.
 */

namespace App;
use Illuminate\Support\Str;
use WP_Error;
/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */

/**
 * Get post reading time with pluralization.
 */
function reading_time($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    $content = get_post_field('post_content', $post_id);
    
    // Fallback if content is empty
    if (empty(strip_tags($content))) {
        return '0 minute';
    }

    $word_count = Str::wordCount(strip_tags($content));
    $minutes = ceil($word_count / 200);

    // If minutes is 1, use 'min', otherwise use 'mins'
    $suffix = ($minutes == 1) ? 'minute' : 'minutes';

    return "{$minutes} {$suffix}";
}

add_filter('wp_list_comments_args', function ($args) {
    $args['callback'] = function ($comment, $args, $depth) {
        $tag = ($args['style'] === 'div') ? 'div' : 'li';
        echo view('partials.comment-simple', ['comment' => $comment, 'args' => $args, 'depth' => $depth, 'tag' => $tag])->render();
    };
    return $args;
});

add_filter('get_the_archive_title', function ($title) {
    if (is_category()) {
        $title = single_cat_title('', false);
    } elseif (is_tag()) {
        $title = single_tag_title('', false);
    } elseif (is_author()) {
        $title = '<span class="vcard">' . get_the_author() . '</span>';
    } elseif (is_tax()) { //for custom post types
        $title = sprintf(__('%1$s'), single_term_title('', false));
    } elseif (is_post_type_archive()) {
        $title = post_type_archive_title('', false);
    }
    return $title;
});
// On accepte un argument $format qui vaut 'list' par défaut
add_action('custom_tag_list', function ($format = 'list') {
    $tagController = new \App\Controllers\TagController(new \App\Models\TagModel());
    echo $tagController->renderTagList($format);
}, 10, 1);

add_action('wp_head', ['App\Controllers\TagController', 'no_index_lowtags']);

add_filter( 'wpseo_breadcrumb_links', 'App\force_real_category_breadcrumb' );

function force_real_category_breadcrumb( array $links ) {
    // On n'agit que sur les articles seuls
    if ( is_singular( 'post' ) ) {
        $categories = get_the_category();

        if ( ! empty( $categories ) ) {
            // On récupère la catégorie (la première, puisqu'il n'y en a qu'une)
            $main_cat = $categories[0];
            
            // On prépare le nouveau lien
            $new_link = array(
                'url'  => get_term_link( $main_cat ),
                'text' => $main_cat->name,
            );

            // On cherche si un lien erroné (index 1) existe déjà pour le remplacer
            // Sinon on l'insère entre Accueil (0) et l'Article (2)
            if ( count( $links ) >= 2 ) {
                // Remplacement du niveau 1 (souvent là où se trouve le "rated-1")
                $links[1] = $new_link;
            } else {
                // Insertion si le tableau est trop court
                array_splice( $links, 1, 0, array( $new_link ) );
            }
        }
    }
    return $links;
}

/**
 * Photoswipe lightbox 
 */

add_action('wp_enqueue_scripts', 'App\charger_photoswipe_blog', 99);
function charger_photoswipe_blog() {
    // On ne le charge que sur les articles de blog (ou pages) et si WC est là
    if ( is_singular('post') && class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style( 'photoswipe' );
        wp_enqueue_style( 'photoswipe-default-skin' );
        wp_enqueue_script( 'photoswipe' );
        wp_enqueue_script( 'photoswipe-ui-default' );
    }
}
add_action('wp_footer', 'App\ajouter_template_html_photoswipe');
function ajouter_template_html_photoswipe() {
    // On ne l'affiche que sur le blog et si WooCommerce est actif pour réutiliser ses styles
    if ( is_singular('post') && class_exists( 'WooCommerce' ) ) {
        ?>
        <div class="pswp" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="pswp__bg"></div>
            <div class="pswp__scroll-wrap">
                <div class="pswp__container">
                    <div class="pswp__item"></div>
                    <div class="pswp__item"></div>
                    <div class="pswp__item"></div>
                </div>
                <div class="pswp__ui pswp__ui--hidden">
                    <div class="pswp__top-bar">
                        <div class="pswp__counter"></div>
                        <button class="pswp__button pswp__button--close" title="Fermer (Esc)"></button>
                        <button class="pswp__button pswp__button--share" title="Partager"></button>
                        <button class="pswp__button pswp__button--fs" title="Plein écran"></button>
                        <button class="pswp__button pswp__button--zoom" title="Zoom +/-"></button>
                        <div class="pswp__preloader">
                            <div class="pswp__preloader__icn">
                              <div class="pswp__preloader__cut">
                                <div class="pswp__preloader__donut"></div>
                              </div>
                            </div>
                        </div>
                    </div>
                    <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
                        <div class="pswp__share-tooltip"></div> 
                    </div>
                    <button class="pswp__button pswp__button--arrow--left" title="Précédent (flèche gauche)"></button>
                    <button class="pswp__button pswp__button--arrow--right" title="Suivant (flèche droite)"></button>
                    <div class="pswp__caption">
                        <div class="pswp__caption__center"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
/**
 * Custom search form
 */
add_filter('get_search_form', function ($form) {
    ob_start();
    echo view('partials.searchform')->render();
    return ob_get_clean();
});
/**
 * Étendre la recherche WordPress aux Tags et Catégories
 */
add_filter('posts_join', function ($join) {
    global $wpdb;
    if (is_search() && !is_admin()) {
        $join .= " LEFT JOIN {$wpdb->term_relationships} tr ON {$wpdb->posts}.ID = tr.object_id ";
        $join .= " LEFT JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id ";
        $join .= " LEFT JOIN {$wpdb->terms} t ON t.term_id = tt.term_id ";
    }
    return $join;
});

add_filter('posts_where', function ($where) {
    global $wpdb;
    if (is_search() && !is_admin()) {
        // On cherche dans le titre, le contenu, mais aussi le nom du terme (tag/cat)
        $where = preg_replace(
            "/\(\s*{$wpdb->posts}.post_title\s+LIKE\s*(\'[^\']+\')\s*\)/",
            "({$wpdb->posts}.post_title LIKE $1) OR ({$wpdb->posts}.post_content LIKE $1) OR (t.name LIKE $1)",
            $where
        );
    }
    return $where;
});

add_filter('posts_groupby', function ($groupby) {
    global $wpdb;
    if (is_search() && !is_admin()) {
        $groupby = "{$wpdb->posts}.ID";
    }
    return $groupby;
});
// excerpt_more should be set the empty.
// add_filter( 'excerpt_more', '__return_empty_string', 21 );

function wpse_134143_excerpt_more_link( string $excerpt ) {
    if (is_admin()) return $excerpt;

    $link = \Roots\view('components.read-more')->render();

    return $excerpt . $link;
}
// Utilisez la constante magique __NAMESPACE__ pour plus de sécurité
add_filter( 'the_excerpt', __NAMESPACE__ . '\\wpse_134143_excerpt_more_link', 21 );

/**
 * EXTRAIT PERSONNALISÉ (YOAST SUR BLOG/ARCHIVES + EXTRAIT DYNAMIQUE & SURLIGNAGE SUR RECHERCHE)
 */
add_filter('get_the_excerpt', 'App\custom_dynamic_excerpt', 20);

function custom_dynamic_excerpt(string $excerpt): string {
    if (is_admin()) {
        return $excerpt;
    }

    $post_id = get_the_ID();
    $yoast_desc = '';

    // 1. Récupération rapide via l'API moderne de Yoast (variables déjà compilées)
    if (function_exists('YoastSEO')) {
        $meta_helper = YoastSEO()->meta->for_post($post_id);
        $yoast_desc = $meta_helper ? $meta_helper->description : '';
    }

    // 2. Fallback si l'article n'est pas encore dans l'index Yoast (ex: aperçu brouillon)
    if (empty($yoast_desc)) {
        $raw_meta = get_post_meta($post_id, '_yoast_wpseo_metadesc', true);
        if (!empty($raw_meta) && function_exists('wpseo_replace_vars')) {
            $yoast_desc = wpseo_replace_vars($raw_meta, get_post($post_id));
        }
    }

    // Nettoyage des balises HTML éventuelles générées par les variables
    $yoast_desc = !empty($yoast_desc) ? esc_html(wp_strip_all_tags($yoast_desc)) : '';

    // 3. Sur le blog, les catégories et autres archives : on privilégie Yoast
    if (!is_search()) {
        return !empty($yoast_desc) ? $yoast_desc : $excerpt;
    }

    // 4. Sur la page de recherche : extraction contextuelle autour du mot recherché
    $query = get_search_query();
    $content = wp_strip_all_tags(strip_shortcodes(get_the_content()));
    $content = preg_replace('/\s+/', ' ', str_replace(["\r", "\n"], ' ', $content));

    $words = array_filter(
        preg_split('/\s+/', preg_quote($query), -1, PREG_SPLIT_NO_EMPTY),
        fn($word) => mb_strlen($word) >= 3
    );

    if (!empty($words)) {
        $first_word = reset($words);
        $pos = mb_stripos($content, $first_word);

        if ($pos !== false) {
            $start = max(0, $pos - 80);
            $fragment = mb_substr($content, $start, 250);
            $prefix = ($start > 0) ? '...' : '';
            $suffix = (mb_strlen($content) > ($start + 250)) ? '...' : '';

            return highlight_search_results($prefix . $fragment . $suffix);
        }
    }

    // 5. Fallback sur la recherche : si le mot n'est pas dans le corps du texte, on prend Yoast ou l'extrait par défaut
    $fallback = !empty($yoast_desc) ? $yoast_desc : $excerpt;
    
    return highlight_search_results($fallback);
}


/**
 * 2. Surligner les mots-clés (Exécuté APRES l'extrait)
 * Priorité 30 pour passer après le filtre précédent
 */
add_filter('the_content', 'App\highlight_search_results', 30);
add_filter('the_excerpt', 'App\highlight_search_results', 30);
add_filter('the_title', 'App\highlight_search_results', 30);

function highlight_search_results(string $text) {
    // On vérifie qu'on est sur une recherche, hors admin, ET dans la boucle principale des résultats
    if (is_search() && !is_admin() && in_the_loop() && is_main_query()) {
        $query = get_search_query();
        if ($query) {
            // 1. On prépare les mots (3 lettres min)
            $words = preg_split('/\s+/', preg_quote($query), -1, PREG_SPLIT_NO_EMPTY);
            $words = array_filter($words, function($word) {
                return mb_strlen($word) >= 3;
            });

            if (!empty($words)) {
                // 2. On crée la liste de mots : (mot1|mot2|mot3)
                $keys = implode('|', $words);

                // 3. LA REGEX "SÉCURISÉE"
                $text = preg_replace_callback(
                    '/(?![^<]*>)\b(' . $keys . ')[a-zàâäéèêëîïôöùûüç]*/iu',
                    function($matches) {
                        return '<mark class="search-highlight">' . $matches[0] . '</mark>';
                    },
                    $text
                );
            }
        }
    }
    return $text;
}



function custom_excerpt_length( $length ) {
return 20;
}
add_filter( 'excerpt_length', 'App\custom_excerpt_length', 999 );

/**
 * Register a custom REST API endpoint to fetch random tags.
 */
function register_random_tags_endpoint() {
    register_rest_route('custom/v1', '/random-tags', array(
        'methods' => 'GET',
        'callback' => 'App\\get_random_tags',
                'permission_callback' => '__return_true', // Add permission_callback for public access

    ));
}

add_action('rest_api_init', 'App\register_random_tags_endpoint');

/**
 * Callback function to fetch random tags.
 */
function get_random_tags(object $request) {
    // Number of tags to fetch randomly
    $num_tags = isset($request['number']) ? intval($request['number']) : 3;

    // Get all tags
    $tags = get_terms(array(
        'taxonomy' => 'post_tag',
        'hide_empty' => false,
    ));

    // Check if there are tags
    if (empty($tags) || is_wp_error($tags)) {
        return new WP_Error('no_tags', 'No tags found', array('status' => 404));
    }

    // Shuffle the tags array to get random tags
    shuffle($tags);

    // Get the specified number of random tags
    $random_tags = array_slice($tags, 0, $num_tags);

    // Prepare the response
    $response = array();
    foreach ($random_tags as $tag) {
        $response[] = array(
            'id' => $tag->term_id,
            'name' => $tag->name,
            'slug' => $tag->slug,
            'count' => $tag->count,
        );
    }


    return rest_ensure_response($response);
}
//Ajout de la card author meta dans le flux du the_content
add_filter('the_content', function ($content) {

    if (is_single() && in_the_loop() && is_main_query() || is_page()) {
        
        // On récupère le code HTML du partial Blade
        $author_meta = \Roots\view('partials.author-meta')->render();
        
        // On fusionne les deux (ici, l'auteur s'affichera AVANT le contenu)
        return $author_meta . $content;
    }

    return $content;
});
