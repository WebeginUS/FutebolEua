<?php

/**
 * Template Name: Modelo de Página de Competição
 */
get_header(); ?>



<section class="cpt-comptetion-conatiner">

    <div class="cpt-button-container">
        <button class="cpt-buy-btn">Comprar Ingressos</button>
    </div>
    <?php
    $terms = get_terms([
        'taxonomy'   => 'league',
        'hide_empty' => false,
    ]);

    if (!is_wp_error($terms)) : ?>
        <div class="cpt-grid">
            <?php foreach ($terms as $term) :
                $term_link = get_term_link($term);
                if (is_wp_error($term_link)) continue;
            ?>
                <div class="cpt-card" data-link="<?php echo esc_url($term_link); ?>">
                    <img src="https://futeboleua.com.br/application/wp-content/uploads/2025/06/42055-messi-continua-a-varrer-os-estados-unidos.jpeg" alt="<?php echo esc_attr($term->name); ?>" />
                    <div class="cpt-card-text">
                        <h3><?php echo esc_html($term->name); ?></h3>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
	

</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.cpt-card').forEach(function(card) {
            card.addEventListener('click', function() {
                const link = card.getAttribute('data-link');
                if (link) {
                    window.location.href = link;
                }
            });
        });
    });
</script>



<?php get_footer(); ?>