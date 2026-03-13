<?php
/*
Template Name: Modelo de Página de Jogador
*/
get_header();
?>

<div class="player-list">
    <div class="player-header">
        <!-- <div class="player-col goals">Goals</div> -->
        <!-- <div class="player-col rank">Rank</div> -->
        <div class="player-col player">Jogador</div>
        <div class="player-col position">Posição</div>
        <div class="player-col nationality">Nacionalidade</div>

    </div>

    <?php
    global $wpdb;
    $table_name = $wpdb->prefix . 'player_profiles';
    $players = $wpdb->get_results("SELECT * FROM $table_name ORDER BY name ASC");

    if ($players) :
        foreach ($players as $player) :
            $image = $player->photo;
            $name = $player->name;
            $position = $player->position;
            $nationality = $player->nationality;
    ?>
            <div class="player-row">
                <!-- <div class="player-col goals">–</div>
                <div class="player-col rank">–</div> -->

                <div class="player-col player">
                    <div style="display: flex; align-items: center;">
                        <?php if (!empty($image)) : ?>
                            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($name); ?>" class="player-img">
                        <?php endif; ?>
                        <span><?php echo esc_html($name); ?></span>
                    </div>
                </div>

                <div class="player-col position">
                    <?php echo esc_html($position ?: '–'); ?>
                </div>

                <div class="player-col nationality">
                    <?php echo esc_html($nationality ?: '–'); ?>
                </div>
            </div>
    <?php
        endforeach;
    endif;
    ?>

    <?php
    wp_reset_postdata(); ?>
</div>


<?php get_footer(); ?>