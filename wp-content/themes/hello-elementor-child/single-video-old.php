<?php get_header(); ?>


<!-- 
<style>
    single-video-page {
        max-width: 800px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .video-player .responsive-embed {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
    }

    .video-player .responsive-embed iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .video-page-container {
        display: flex;
        gap: 30px;
    }

    .video-main-left {
        flex: 2 1 65%;
    }

    .video-sidebar-right {
        flex: 1 1 35%;
        max-width: 350px;
    }

    .responsive-embed {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
    }

    .responsive-embed iframe,
    .responsive-embed video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .video-list-item {
        margin-bottom: 15px;
    }

    .video-thumb img {
        width: 100%;
        height: auto;
        display: block;
    }

    .video-list-title {
        font-size: 14px;
        padding: 5px 0;
        color: #222;
    }

    @media (max-width: 768px) {
        .video-page-container {
            flex-direction: column;
        }

        .video-sidebar-right {
            max-width: 100%;
            margin-top: 30px;
        }
    }
</style> -->



<div class="container">
    <div class="row p-5">
        <div class="col-md-8 ">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <div class="video-player">
                        <?php
                        $video = get_field('video');
                        if ($video): ?>
                            <div class="responsive-embed">
                                <?php echo $video; ?>
                            </div>
                        <?php else: ?>
                            <p>No video found.</p>
                        <?php endif; ?>
                    </div>
                    <div class="video-header">
                        <div class="club-video-meta-category"> <?php echo esc_html(get_field('video_category')); ?></div>

                        <h1><?php the_field('title'); ?></h1>
                    </div>
                    <div class="video-content">
                        <?php the_content(); ?>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
        <div class="col-md-4 ">
            <div class="video-grid-wrapper">
                <?php
                $args = array(
                    'post_type' => 'video',
                    'posts_per_page' => 8
                );
                $query = new WP_Query($args);
                if ($query->have_posts()):
                    while ($query->have_posts()): $query->the_post();
                        $title = get_field('title');
                        $category = get_field('video_category');
                        $video = get_field('video');
                ?>
                        <div class="video-grid-item">
                            <div class="video-thumbnail video-wrapper">
                                <?php if ($video): ?>
                                    <div class="responsive-embed">
                                        <?php echo $video; ?>
                                        <a href="<?php the_permalink(); ?>" class="video-overlay-link"></a>
                                    </div>
                                <?php else: ?>
                                    <div class="no-video">No Video</div>
                                <?php endif; ?>
                            </div>

                            <div class="video-meta-text">
                                <div class="club-video-meta-category"><?php echo esc_html($category); ?></div>
                                <a href="<?php the_permalink(); ?>" class="club-post-title"><?php echo esc_html($title); ?></a>

                            </div>
                        </div>
                <?php endwhile;
                    wp_reset_postdata();
                endif; ?>
            </div>
        </div>
    </div>
</div>


<?php get_footer(); ?>