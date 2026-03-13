<?php get_header(); ?>

<style>
    .category-news-container {
        margin-top: 65px;
    }

    .news-main-grid {
        margin: 40px;
    }

    .category-posts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;

    }

    .category-post-card {
        background: #f9f9f9;
        border-radius: 8px;
        transition: 0.3s ease;
    }

    .category-post-card:hover {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .category-post-card img {
        max-width: 100%;
        height: auto;
        display: block;
        border-radius: 5px;
        margin-bottom: 10px;
        max-height: 152px;
    }

    .category-post-card .post-title {
        color: #02357B !important;
        font-weight: bold;
        font-size: 16px;
    }

    .pagination {
        margin-top: 30px;
        text-align: center;
    }

    .pagination a {
        display: inline-block;
        margin: 0 40px;
        padding: 8px 12px;
        background: #02357B;
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
    }
</style>

<div class="category-news-container">


    <?php
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 12,
        'paged' => $paged,
        'cat' => get_queried_object_id()
    );
    $query = new WP_Query($args);
    ?>

    <?php if ($query->have_posts()) : ?>
        <div class="news-main-grid">
            <h1>Categoria: <?php single_cat_title(); ?></h1>
            <div class="category-posts-grid">

                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <div class="category-post-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); ?>
                            </a>
                        <?php endif; ?>
                        <div class="post-categories">
                            <?php
                            $categories = get_the_category();
                            if ($categories) {
                                foreach ($categories as $category) {
                                    echo '<span class="post-category">' . esc_html($category->name) . '</span> | ';
                                }
                            }
                            ?>
                        </div
                            <h2><a  class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php if (get_previous_posts_link('', $query->max_num_pages)) : ?>
                    <?php previous_posts_link('« Previous', $query->max_num_pages); ?>
                <?php endif; ?>

                <?php if (get_next_posts_link('', $query->max_num_pages)) : ?>
                    <?php next_posts_link('Next »', $query->max_num_pages); ?>
                <?php endif; ?>
            </div>

            <?php wp_reset_postdata(); ?>
        </div>
    <?php else : ?>
        <p>No posts found in this category.</p>
    <?php endif; ?>

    <?php get_footer(); ?>

</div>