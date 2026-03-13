<?php

/**
 * Enqueue parent and child theme styles
 */
add_action('wp_enqueue_scripts', function () {
    // Load parent theme stylesheet
    wp_enqueue_style('hello-elementor-style', get_template_directory_uri() . '/style.css');

    // Load child theme stylesheet with cache-busting version
    wp_enqueue_style(
        'hello-elementor-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        ['hello-elementor-style'],
        filemtime(get_stylesheet_directory() . '/style.css')
    );
});





function register_my_menus()
{
    register_nav_menus(
        array(
            'main-menu' => __('Menu Principal'),
        )
    );
}
add_action('init', 'register_my_menus');


function custom_dynamic_submenu()
{
    ob_start();

    $locations = get_nav_menu_locations();

    if (!isset($locations['main-menu'])) return '';

    $menu_id = $locations['main-menu'];
    $menu_items = wp_get_nav_menu_items($menu_id);
    if (!$menu_items) return '';

    $current_object_id = get_queried_object_id();
    $current_url       = get_permalink($current_object_id);

    $parent_id = 0;

    foreach ($menu_items as $item) {
        if ($item->object_id == $current_object_id) {
            $parent_id = $item->menu_item_parent ? $item->menu_item_parent : $item->ID;
            break;
        }
    }

    $submenu_items = [];
    foreach ($menu_items as $item) {
        if ($item->menu_item_parent == $parent_id) {
            $submenu_items[] = $item;
        }
    }

    if (!empty($submenu_items)) {
?>
        <style>
            /* Reset default list styles */
            .my-custom-main-menu {
                display: flex;
                flex-wrap: wrap;
                list-style: none;
                padding: 0;
                margin: 0;
            }

            /* Menu items in a row */
            .my-custom-main-menu>li {
                position: relative;
            }

            /* Links - default style */
            .my-custom-main-menu>li>a {
                display: inline-block;
                padding: 10px 15px;
                color: #FFFFFF;
                text-decoration: none;
                transition: all 0.3s ease;
                border-bottom: 2px solid transparent;

                /* Font styles */
                font-family: "Roboto", Sans-serif;
                font-size: 15px;
                font-weight: 600;
            }

            /* Hover effect - blue color */
            .my-custom-main-menu>li>a:hover {
                color: #02357B;
            }

            /* Active menu item - blue underline */
            .custom-sub-menu-active {
                border-bottom: 2px solid #02357B;
                color: #02357B;
            }

            /* --- DROPDOWN --- */
            .my-custom-more-button {
                position: relative;
            }

            /* Dropdown hidden by default */
            .my-custom-more-dropdown {
                display: none;
                position: absolute;
                top: 100%;
                right: 0;
                background-color: #02357B;
                padding: 0;
                margin: 0;
                list-style: none;
                min-width: 250px;
                max-width: 1000px;
                z-index: 1000;
            }

            /* Show dropdown on hover */
            .my-custom-more-button:hover .my-custom-more-dropdown {
                display: block;
            }

            /* Dropdown list items */
            .my-custom-more-dropdown li {
                width: 100%;
            }

            /* Dropdown links */
            .my-custom-more-dropdown li a {
                display: block;
                padding: 10px 15px;
                color: #fff;
                text-decoration: none;
                border-bottom: 2px solid transparent;
                transition: all 0.3s ease;

                /* Font styles */
                font-family: "Roboto", Sans-serif;
                font-size: 15px;
                font-weight: 600;
            }

            /* Dropdown hover - red underline */
            .my-custom-more-dropdown li a:hover {
                background-color: #e5e5e5;
                color: #DA213A;
            }
        </style>


        <nav aria-label="Menu" class="">
            <ul id="main-nav-menu" class=" child-sub-menu my-custom-main-menu">
                <?php foreach ($submenu_items as $submenu):
                    $is_active = ($submenu->object_id == $current_object_id || trailingslashit($submenu->url) == trailingslashit($current_url));
                ?>
                    <li class="menu-item-<?php echo esc_attr($submenu->ID); ?>">
                        <a href="<?php echo esc_url($submenu->url); ?>" class=" custom-sub-menu-item <?php echo $is_active ? 'custom-sub-menu-active' : ''; ?>">
                            <?php echo esc_html($submenu->title); ?>
                        </a>
                    </li>
                <?php endforeach; ?>

                <li class="my-custom-more-button" style="display: none; position: relative;">
                    <a href="#" class="elementor-item" onclick="return false;">Mais</a>
                    <ul class="nav-menu-dropdown my-custom-more-dropdown"></ul>
                </li>
            </ul>
        </nav>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const mainMenu = document.querySelector('.my-custom-main-menu');
                const moreButton = document.querySelector('.my-custom-more-button');
                const moreDropdown = document.querySelector('.my-custom-more-dropdown');
                const menuItems = Array.from(mainMenu.children).filter(item => !item.classList.contains('my-custom-more-button'));

                function handleOverflow() {
                    menuItems.forEach(item => mainMenu.appendChild(item));
                    moreDropdown.innerHTML = '';
                    moreButton.style.display = 'none';

                    let totalWidth = 0;
                    const availableWidth = mainMenu.offsetWidth;
                    let moreButtonActualWidth = moreButton.offsetWidth;
                    if (moreButton.style.display === 'none') {
                        moreButton.style.display = 'list-item';
                        moreButtonActualWidth = moreButton.offsetWidth;
                        moreButton.style.display = 'none';
                    }
                    mainMenu.appendChild(moreButton);

                    // Iterate through menu items to check for overflow
                    for (let i = 0; i < menuItems.length; i++) {
                        const item = menuItems[i];
                        totalWidth += item.offsetWidth;

                        if (totalWidth + moreButtonActualWidth + 7 > availableWidth && i > 0) {
                            for (let j = i; j < menuItems.length; j++) {
                                const overflowItem = menuItems[j];
                                moreDropdown.appendChild(overflowItem);
                            }
                            moreButton.style.display = 'list-item';
                            break;
                        }
                    }
                    if (moreDropdown.children.length > 0 && moreButton.style.display === 'none') {
                        moreButton.style.display = 'list-item';
                    }
                }

                // Run on initial load
                handleOverflow();

                // Run on window resize (debounced for performance)
                let resizeTimeout;
                window.addEventListener('resize', function() {
                    // clearTimeout(resizeTimeout);
                    // resizeTimeout = setTimeout(handleOverflow, 100);
                    handleOverflow()
                });

                moreButton.addEventListener('click', function(event) {
                    event.preventDefault();
                    moreDropdown.style.display = moreDropdown.style.display === 'block' ? 'none' : 'block';
                });

                document.addEventListener('click', function(event) {
                    if (!moreButton.contains(event.target) && !moreDropdown.contains(event.target)) {
                        moreDropdown.style.display = 'none';
                    }
                });
            });
        </script>

    <?php
    }

    return ob_get_clean();
}
add_shortcode('dynamic_submenu', 'custom_dynamic_submenu');



add_filter('anwpfl/tmpl/shortcode_club', function ($template_path) {
    return get_stylesheet_directory() . '/anwp-football-leagues/shortcode-club.php';
});


function register_sports_post_types()
{

    // Competitions
    register_post_type('competition', array(
        'labels' => array(
            'name' => 'Competitions',
            'singular_name' => 'Competition',
            'add_new_item' => 'Add Competition'
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'competitions'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-awards',
    ));


    // Season taxonomy
    register_taxonomy('season', 'competition', array(
        'labels' => array(
            'name' => 'Seasons',
            'singular_name' => 'Season',
            'add_new_item' => 'Add New Season',
            'new_item_name' => 'New Season Name',
        ),
        'public' => true,
        'hierarchical' => false,
        'show_in_rest' => true,
    ));


    register_taxonomy('league', 'competition', array(
        'labels' => array(
            'name' => 'Leagues',
            'singular_name' => 'Leagues',
            'add_new_item' => 'Add New Leagues',
            'new_item_name' => 'New Leagues Name',
        ),
        'public' => true,
        'hierarchical' => false,
        'show_in_rest' => true,
    ));


    register_post_type('standings_table', array(
        'labels' => array(
            'name' => 'Standings Tables',
            'singular_name' => 'Standings Table',
            'add_new_item' => 'Add Standings Table',
            'edit_item' => 'Edit Standings Table',
        ),
        'public' => true,
        'has_archive' => false,
        'rewrite' => array('slug' => 'standings'),
        'supports' => array('title', 'editor'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-list-view',
        'show_in_menu' => 'edit.php?post_type=competition', // ← This makes it appear under "Competitions"
    ));





    // Players
    register_post_type('player', array(
        'labels' => array(
            'name' => 'Players',
            'singular_name' => 'Player',
            'add_new_item' => 'Add Player'
        ),
        'public' => true,
        'has_archive' => false,
        'rewrite' => array('slug' => 'players'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-universal-access',
    ));

    // Clubs
    register_post_type('club', array(
        'labels' => array(
            'name' => 'Clubs',
            'singular_name' => 'Club',
            'add_new_item' => 'Add Club'
        ),
        'public' => true,
        'has_archive' => false,
        'rewrite' => array('slug' => 'clubs'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-building',
    ));

    // Matches
    register_post_type('match', array(
        'labels' => array(
            'name' => 'Matches',
            'singular_name' => 'Match',
            'add_new_item' => 'Add Match'
        ),
        'public' => true,
        'has_archive' => false,
        'rewrite' => array('slug' => 'matches'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-tickets-alt',
    ));

    // Staff
    register_post_type('staff', array(
        'labels' => array(
            'name' => 'Staff',
            'singular_name' => 'Staff',
            'add_new_item' => 'Add Staff'
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'staff'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-id-alt',
    ));

    // Referee
    register_post_type('referee', array(
        'labels' => array(
            'name' => 'Referees',
            'singular_name' => 'Referee',
            'add_new_item' => 'Add Referee'
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'referees'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-visibility',
    ));

    //  Video 
    register_post_type('video', array(
        'labels' => array(
            'name' => 'Videos',
            'singular_name' => 'Video',
            'add_new_item' => 'Add Video'
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'videos'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-video-alt3',
    ));
}
add_action('init', 'register_sports_post_types');


function add_bootstrap_to_theme()
{
    // Bootstrap CSS
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css');


    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'add_bootstrap_to_theme');




function enqueue_all_styles()
{
    wp_enqueue_style(
        'player-template',
        get_stylesheet_directory_uri() . '/assets/css/player-template.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/player-template.css') // Cache busting with last modified time
    );

    wp_enqueue_style(
        'standings-template',
        get_stylesheet_directory_uri() . '/assets/css/standings-template.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/standings-template.css') // Cache busting with last modified time
    );

    wp_enqueue_style(
        'match-template',
        get_stylesheet_directory_uri() . '/assets/css/match-template.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/match-template.css') // Cache busting with last modified time
    );
    wp_enqueue_style(
        'comptetion-template',
        get_stylesheet_directory_uri() . '/assets/css/comptetion-template.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/comptetion-template.css') // Cache busting with last modified time
    );
    wp_enqueue_style(
        'texonomy-league',
        get_stylesheet_directory_uri() . '/assets/css/texonomy-league.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/texonomy-league.css') // Cache busting with last modified time
    );

    wp_enqueue_style(
        'club-template',
        get_stylesheet_directory_uri() . '/assets/css/club-template.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/club-template.css') // Cache busting with last modified time
    );

    wp_enqueue_style(
        'single-club',
        get_stylesheet_directory_uri() . '/assets/css/single-club.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/single-club.css') // Cache busting with last modified time
    );
    wp_enqueue_style(
        'stats-template',
        get_stylesheet_directory_uri() . '/assets/css/stats-template.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/stats-template.css') // Cache busting with last modified time
    );

    wp_enqueue_style(
        'single-video',
        get_stylesheet_directory_uri() . '/assets/css/single-video.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/single-video.css') // Cache busting with last modified time
    );
    wp_enqueue_style(
        'world-cup',
        get_stylesheet_directory_uri() . '/assets/css/world-cup-template.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/world-cup-template.css') // Cache busting with last modified time
    );
}
add_action('wp_enqueue_scripts', 'enqueue_all_styles');


function video_grid_shortcode()
{
    ob_start();
?>
    <div class="acf-custom-video-grid">
        <?php
        $args = array(
            'post_type' => 'video',
            'posts_per_page' => 3
        );
        $query = new WP_Query($args);
        if ($query->have_posts()):
            while ($query->have_posts()): $query->the_post();
                $title = get_field('title');
                $category = get_field('video_category');
                $video = get_field('video');
        ?>
                <div class="acf-video-grid-item">
                    <div class="acf-video-thumbnail acf-video-wrapper">
                        <?php if ($video): ?>
                            <div class="acf-responsive-embed">
                                <?php echo $video; ?>
                                <a href="<?php the_permalink(); ?>" class="acf-video-overlay-link"></a>
                            </div>
                        <?php else: ?>
                            <div class="acf-no-video">Sem Vídeo</div>
                        <?php endif; ?>
                    </div>

                    <div class="acf-video-meta-text">
                        <div class="acf-club-video-meta-category"><?php echo esc_html($category); ?></div>
                        <a href="<?php the_permalink(); ?>" class="acf-club-post-title"><?php echo esc_html($title); ?></a>
                    </div>
                </div>
        <?php endwhile;
            wp_reset_postdata();
        endif; ?>
    </div>
<?php
    return ob_get_clean();
}
add_shortcode('video_grid', 'video_grid_shortcode');




// Registered news filter

add_action('elementor/query/club_news_filter', function ($query) {
    if (is_singular('club')) {
        $club_slug = get_post_field('post_name', get_the_ID());

        $query->set('category_name', $club_slug);
    }
});

// Register video filter 

add_action('elementor/query/club_videos', function ($query) {
    if (is_singular('club')) {
        // Get the current club post slug
        $club_slug = get_post_field('post_name', get_the_ID());

        // Add meta_query filter for the ACF field "video_category"
        $meta_query = $query->get('meta_query') ?: [];
        $meta_query[] = [
            'key'     => 'video_category',
            'value'   => $club_slug,
            'compare' => '='
        ];
        $query->set('meta_query', $meta_query);
    }
});


// Register league filter dyanamic 
add_action('elementor/query/league_news_filter', function ($query) {
    if (is_tax('league')) {
        $term = get_queried_object();
        if ($term && !is_wp_error($term)) {
            $league_slug = $term->slug;

            $query->set('category_name', $league_slug);
        }
    }
});

require_once plugin_dir_path(__FILE__) . 'includes/custom-shortcode.php';

function club_or_league_category_url_shortcode() {
    // On single 'club' post
    if (is_singular('club')) {
        $slug = get_post_field('post_name', get_the_ID());
        return home_url('/category/' . $slug . '/');
    }

    // On taxonomy archive (like 'league')
    if (is_tax('league')) {
        $term = get_queried_object();
        if ($term && !is_wp_error($term)) {
            return home_url('/category/' . $term->slug . '/');
        }
    }

    return '';
}
add_shortcode('category_url', 'club_or_league_category_url_shortcode');


