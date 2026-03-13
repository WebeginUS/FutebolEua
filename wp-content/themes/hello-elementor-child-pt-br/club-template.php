<?php

/**
 * Template Name: Modelo de Página de Clube
 * Description: A Custom Page Template for WordPress
 */

get_header();
?>


<div class="clp-club-list">

    <?php

    $args = array(
        'post_type' => 'club',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby'    => 'name',
        'order'        => 'ASC'

    );
    $club_query = new WP_Query($args);

    if ($club_query->have_posts()):
        while ($club_query->have_posts()): $club_query->the_post();
            $club_name = get_field('club_name');
            $club_image = get_field('club_image');
    ?>


            <div class="clp-club-card" data-href="<?php the_permalink(); ?>">
                <div class="custom-card-inner">
                    <div class="clp-club-image">
                        <img class="custom-logo" src="<?php echo esc_url($club_image['url']); ?>" alt="Logo">
                    </div>
                    <div class="clp-club-name">
                        <div>
                            <?php if ($club_name): ?>
                                <h3 class="custom-name"><?php echo esc_html($club_name); ?></h3>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="custom-arrow">→</span>
                        </div>
                    </div>
                </div>

            </div>

    <?php
        endwhile;
        wp_reset_postdata();
    else:
        echo '<p>Nenhum clube encontrado.</p>';
    endif;
    ?>


</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const cards = document.querySelectorAll(".clp-club-card");
        cards.forEach(card => {
            card.style.cursor = "pointer";
            card.addEventListener("click", function() {
                const href = this.getAttribute("data-href");
                if (href) {
                    window.location.href = href;
                }
            });
        });
    });
</script>


<?php get_footer(); ?>