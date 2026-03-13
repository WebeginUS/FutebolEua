<?php get_header(); ?>


<?php

$league_id = get_field('league_id');
$season = date("Y");
$term = get_queried_object();
$league_slug = $term->slug;

?>


<div class="slp-container">
    <div class="slp-left-container">

        <?php
        global $wpdb;

        // Make sure $league_id and $season are safely set and sanitized
        $league_id = intval($league_id);
        $season = sanitize_text_field($season);

        // Fetch current week fixtures
        $fixtures = $wpdb->get_results($wpdb->prepare("
    SELECT *, WEEK(`match_date`, 1) AS week_number 
    FROM `wp_fixtures` 
    WHERE `league_id` = %d
      AND `season` = %s
      AND WEEK(`match_date`, 1) = WEEK(CURDATE(), 1) 
      AND YEAR(`match_date`) = YEAR(CURDATE()) 
    ORDER BY `match_date` ASC
", $league_id, $season));

        if ($fixtures):
            // Group fixtures by match day
            $grouped_by_day = [];
            foreach ($fixtures as $fixture) {
                $date = date('l j F', strtotime($fixture->match_date));
                $grouped_by_day[$date][] = $fixture;
            }
        ?>
            <div class="slp-match-fixtures-container">
                <div class="fc-fixtures-card">
                    <div class="fc-card-header">
                        <img loading="lazy" decoding="async" width="40" height="60"
                            src="https://futeboleua.com.br/application/wp-content/uploads/2025/03/competition_4_small.png"
                            class="attachment-full size-full wp-image-40644" alt="">
                        <h1 class="fc-week-title">Semana de Jogos <?= esc_html($fixtures[0]->week_number) ?></h1>
                    </div>

                    <div>
                        <p class="fc-message">Todos os horários exibidos estão no seu horário local</p>
                    </div>

                    <?php foreach ($grouped_by_day as $match_date => $matches): ?>
                        <div class="fc-fixture-day">
                            <?= esc_html($match_date) ?>
                        </div>
                        <?php foreach ($matches as $match): ?>
                            <div class="fc-fixtures-info">
                                <div class="fc-home-team-name">
                                    <span><?= esc_html($match->home_team) ?></span>
                                </div>
                                <div class="fc-time">
                                    <span> <?= esc_html(date('H:i', strtotime($match->match_date))) ?></span>
                                </div>
                                <div class="fc-away-team-name">
                                    <span> <?= esc_html($match->away_team) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>

                    <div class="slp-view-more-btn">
                        <a href="matches"> View More
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <p>Nenhuma partida encontrada para esta semana.</p>
        <?php endif; ?>

        <h1> Maiores Pontuações</h1>
        <div class="slp-top-scorer-player">
            <?php
            global $wpdb;

            // Fetch top 4 players by goals
            $top_goals = $wpdb->get_results(
                $wpdb->prepare("
        SELECT player_name, team_name, goals AS stat, photo AS player_image
        FROM {$wpdb->prefix}top_scorers
        WHERE league_id = %d AND season = %d
        ORDER BY goals DESC
        LIMIT 4
    ", $league_id, $season)
            );

            ?>

            <?php if (!empty($top_goals)) : ?>
                <?php foreach ($top_goals as $player) : ?>
                    <div class="stat-column">
                        <p class="stat-heading">Goals</p>
                        <div>
                            <img src="<?php echo esc_url($player->player_image); ?>" alt="<?php echo esc_attr($player->player_name); ?>">
                        </div>
                        <div class="fist-top-featured-player goal">
                            <div class="player-info">
                                <h4><?php echo esc_html($player->player_name); ?></h4>
                                <p><?php echo esc_html($player->team_name); ?></p>
                            </div>
                            <div class="player-count"><?php echo esc_html($player->stat); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="stat-column">
                    <p>Não há dados de artilharia disponíveis.</p>
                </div>
            <?php endif; ?>
        </div>


    </div>
    <div class="slp-right-container">
        <div class="slp-featured-grid">
            <!-- Left Side (1 Big Post) -->
            <div class="slp-featured-left">
                <?php

                $main_post = new WP_Query([
                    'post_type' => 'post',
                    'posts_per_page' => 1,
                    'category_name' => $league_slug
                ]);

                if ($main_post->have_posts()) :
                    while ($main_post->have_posts()) : $main_post->the_post();
                        $main_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                        $categories = get_the_category();
                ?>
                        <div class="slp-featured-card">
                            <?php if ($main_image): ?>
                                <img src="<?php echo esc_url($main_image); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                            <div class="slp-featured-content">
                                <div class="slp-post-meta">
                                    <?php if (!empty($categories)): ?>
                                        <?php foreach ($categories as $index => $category): ?>
                                            <?php if ($index > 0): ?><span> | </span><?php endif; ?>
                                            <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                                                <?php echo esc_html($category->name); ?>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <a href="<?php the_permalink(); ?>">
                                    <h3><?php the_title(); ?></h3>
                                </a>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>

            <!-- Right Side (2 Small Posts) -->
            <div class="slp-featured-right">
                <?php
                $side_posts = new WP_Query([
                    'post_type'      => 'post',
                    'posts_per_page' => 2,
                    'offset'         => 1,
                    'category_name' => $league_slug
                ]);

                if ($side_posts->have_posts()) :
                    while ($side_posts->have_posts()) : $side_posts->the_post();
                        $side_image = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                        $categories = get_the_category();
                ?>
                        <div class="slp-featured-card">
                            <?php if ($side_image): ?>
                                <img src="<?php echo esc_url($side_image); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                            <div class="slp-featured-content">
                                <div class="slp-post-meta">
                                    <?php if (!empty($categories)): ?>
                                        <?php foreach ($categories as $index => $category): ?>
                                            <?php if ($index > 0): ?><span> | </span><?php endif; ?>
                                            <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                                                <?php echo esc_html($category->name); ?>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <a href="<?php the_permalink(); ?>">
                                    <h6><?php the_title(); ?></h6>
                                </a>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>


        <div class="latest-news-container">

            <div class="news-header">

                <h1>Últimas Notícias</h1>
                <a href="<?php echo home_url('/category/' . $league_slug); ?>">More News</a>
            </div>

            <div class="slp-post-grid">
                <?php
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 4,
                    'offset'         => 3,
                    'category_name' => $league_slug
                );


                $query = new WP_Query($args);

                if ($query->have_posts()) {
                    while ($query->have_posts()) {
                        $query->the_post();
                        $image_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                        $categories = get_the_category();
                        $first_cat = !empty($categories) ? $categories[0]->name : '';
                        $second_cat = !empty($categories[1]) ? $categories[1]->name : '';
                ?>
                        <div class="slp-post-card">
                            <?php if ($image_url): ?>
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/180x100?text=Image" alt="No image">
                            <?php endif; ?>

                            <div class="slp-post-meta">
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $index => $category): ?>
                                        <?php if ($index > 0): ?><span> | </span><?php endif; ?>
                                        <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                                            <?php echo esc_html($category->name); ?>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>



                            <div class="slp-post-title">
                                <a href="<?php the_permalink(); ?>">
                                    <h6><?php echo wp_trim_words(get_the_title(), 10, '...'); ?></h6>
                                </a>
                            </div>
                        </div>
                <?php
                    }
                    wp_reset_postdata();
                } else {
                    echo 'No posts found.';
                }
                ?>
            </div>
        </div>


        <div class="league-standings-container">
            <h1>
               Classificação
            </h1>
            <?php
            global $wpdb;

            // Get distinct seasons from DB
            // $seasons = $wpdb->get_col("SELECT DISTINCT season FROM wp_standings ORDER BY season DESC");

            // Get current year
            // $current_year = date('Y');

            // Get season from query var or default
            // $selected_season = isset($_GET['season']) ? intval($_GET['season']) : $current_year;


            // Get standings for selected season and league
            $standings = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM wp_standings WHERE season = %d AND league_id = %d ORDER BY `rank` ASC",
                $season,
                $league_id
            ));
            ?>

            <div class="stp-league-standings-container">
                <div class="stp-standings-wrapper">
                    <div class="stp-standings-table">
                        <table class="stp-table">
                            <thead>
                                <tr class="stp-table-header">
                                    <th>Rank</th>
                                    <th>Clube</th>
                                    <th>Pontos</th>
                                    <th>GP</th>
                                    <th>W</th>
                                    <th>L</th>
                                    <th>D</th>
                                    <th>G</th>
                                    <th>GC</th>
                                    <th>GD</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($standings) : ?>
                                    <?php foreach ($standings as $row) : ?>
                                        <?php
                                        $logo = '';
                                        if (!empty($row->json_data)) {
                                            $json = json_decode($row->json_data);
                                            $logo = $json->team->logo ?? '';
                                        }
                                        ?>
                                        <tr>
                                            <td><?php echo esc_html($row->rank); ?></td>
                                            <td class="stp-club-cell">
                                                <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($row->club); ?> Logo">
                                                <span><?php echo esc_html($row->club); ?></span>
                                            </td>
                                            <td><?php echo esc_html($row->points); ?></td>
                                            <td><?php echo esc_html($row->game_played); ?></td>
                                            <td><?php echo esc_html($row->won); ?></td>
                                            <td><?php echo esc_html($row->loss); ?></td>
                                            <td><?php echo esc_html($row->draws); ?></td>
                                            <td><?php echo esc_html($row->goals); ?></td>
                                            <td><?php echo esc_html($row->goals_conceded); ?></td>
                                            <td><?php echo esc_html($row->goal_differential); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="10">Nenhum dado de classificação encontrado.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

</div>

<?php get_footer(); ?>