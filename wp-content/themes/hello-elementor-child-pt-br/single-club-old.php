<?php get_header(); ?>

<?php
global $wpdb;

$club_name = get_field('club_name');
$club_image = get_field('club_image');
$club_id = get_field('club_id');
$official_website = get_field('official_website');
$club_shop = get_field('official_club_shop');
$buy_matchday_hospitality = get_field('buy_matchday_hospitality');
$club_ticket_information = get_field('club_ticket_information');
$official_website_link = get_field('official_website_link');
$club_slug = get_post_field('post_name', get_post());

$season = date('Y');



// Fetch player data from wp_squads table
$players = $wpdb->get_results(
    $wpdb->prepare("SELECT * FROM wp_squads WHERE team_id = %d ORDER BY position, age", $club_id)
);

$grouped_players = [];
foreach ($players as $player) {
    $grouped_players[$player->position][] = $player;
}


if (have_posts()) :
    while (have_posts()) : the_post(); ?>
        <div class="team-hero">
            <div class="team-hero-top">
                <div class="team-hero-left">
                    <img class="club-header__badge" src="<?php echo esc_url($club_image['url']); ?>" alt="Club Badge">
                    <div>
                        <h1 class="team-name"><?php echo esc_html($club_name); ?></h1>
                        <a href="<?php echo esc_url($official_website_link); ?>" target="_blank" style="color:white;">Official Website<span>&rarr;</span></a>
                    </div>
                </div>
                <?php
                $club_est = get_field('club_est');
                $club_stadium = get_field('club_stadiaum');
                ?>

                <?php if ($club_est || $club_stadium): ?>
                    <div class="team-aditional-info">
                        <?php if ($club_est): ?>
                            <div class="team-est">
                                <span>Est.</span>
                                <h4><?php echo esc_html($club_est); ?></h4>
                            </div>
                        <?php endif; ?>

                        <?php if ($club_stadium): ?>
                            <div class="team-stadium">
                                <span>Stadium</span>
                                <h4><?php echo esc_html($club_stadium); ?></h4>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
            <div class="tab-scroll-wrapper">
                <ul class="nav nav-tabs team-nav" id="arsenalTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab" aria-controls="overview" aria-selected="true">Overview</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="squad-tab" data-bs-toggle="tab" data-bs-target="#squad" type="button" role="tab" aria-controls="squad" aria-selected="false">Squad</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="fixtures-tab" data-bs-toggle="tab" data-bs-target="#fixtures" type="button" role="tab" aria-controls="fixtures" aria-selected="false">Fixtures</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button" role="tab" aria-controls="stats" aria-selected="false">Stats</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tickets-tab" data-bs-toggle="tab" data-bs-target="#tickets" type="button" role="tab" aria-controls="tickets" aria-selected="false">Tickets</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="stadium-tab" data-bs-toggle="tab" data-bs-target="#stadium" type="button" role="tab" aria-controls="stadium" aria-selected="false">Stadium</button>
                    </li>

                </ul>
            </div>

        </div>
        <div class="tab-content p-3 border border-top-0" id="arsenalTabContent">
            <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                <div class="sc-info-wrapper">
                    <div class="sc-left">
                        <!-- Visit Club Website Section -->
                        <h3>Visit <?php echo esc_html($club_name); ?> Website</h3>

                        <?php if ($official_website): ?>
                            <div class="sc-button">
                                <a href="<?php echo esc_url($official_website); ?>" target="_blank">Official Website<span>&rarr;</span></a>
                            </div>
                        <?php endif; ?>

                        <?php if ($club_shop): ?>
                            <div class="sc-button">
                                <a href="<?php echo esc_url($club_shop); ?>" target="_blank">Official Club Shop<span>&rarr;</span></a>
                            </div>
                        <?php endif; ?>

                        <?php if ($buy_matchday_hospitality): ?>
                            <div class="sc-button">
                                <a href="<?php echo esc_url($buy_matchday_hospitality); ?>" target="_blank">Buy Matchday Hospitality<span>&rarr;</span></a>
                            </div>
                        <?php endif; ?>

                        <!-- Buy Club Tickets Section -->
                        <h3>Buy <?php echo esc_html($club_name); ?> Tickets</h3>

                        <?php if ($club_ticket_information): ?>
                            <div class="sc-button">
                                <a href="<?php echo esc_url($club_ticket_information); ?>" target="_blank">Club Ticket Information<span>&rarr;</span></a>
                            </div>
                        <?php endif; ?>

                        <?php if ($official_website_link): ?>
                            <div class="sc-button">
                                <a href="<?php echo esc_url($official_website_link); ?>" target="_blank">Official Website Link<span>&rarr;</span></a>
                            </div>
                        <?php endif; ?>

                        <!-- GET CURRENT WEEK FIXTURE  -->

                        <?php
                        global $wpdb;

                        // Set your club's home team ID


                        // Get fixtures where the team is playing at home this week
                        $fixtures = $wpdb->get_results("
                              SELECT *, WEEK(`match_date`, 1) AS week_number
                             FROM `wp_fixtures`
                             WHERE `home_team_id` = $club_id
                               AND `season` = $season
                               AND WEEK(`match_date`, 1) = WEEK(CURDATE(), 1)
                               AND YEAR(`match_date`) = YEAR(CURDATE())
                             ORDER BY `match_date` ASC
                         ");
                        if ($fixtures):
                            // Group fixtures by date (e.g., "Monday 7 July")
                            $grouped_by_day = [];
                            foreach ($fixtures as $fixture) {
                                $date = date('l j F', strtotime($fixture->match_date));
                                $grouped_by_day[$date][] = $fixture;
                            }
                        ?>
                            <div class="fc-fixtures-card">
                                <div class="fc-card-header">
                                    <img loading="lazy" decoding="async" width="40" height="60"
                                        src="https://futeboleua.com.br/application/wp-content/uploads/2025/03/competition_4_small.png"
                                        class="attachment-full size-full wp-image-40644" alt="">
                                    <h1 class="fc-week-title">Match Week <?= esc_html($fixtures[0]->week_number) ?></h1>
                                </div>

                                <div>
                                    <p class="fc-message">All times shown are your local time</p>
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
                            </div>


                        <?php else: ?>
                            <p>Nenhuma partida encontrada para esta semana.</p>
                        <?php endif; ?>



                    </div>

                    <div class="sc-right ">
                        <div class="membership-box">
                            <div class="membership-content">
                                <h3><?php echo esc_html($club_name); ?> Digital Membership</h3>
                                <p>Sign up to the <?php echo esc_html($club_name); ?> Player to watch the latest <?php echo esc_html($club_name); ?> videos including match highlights, team news and interviews with the manager and players.</p>
                                <div class="sc-button small">
                                    <a href="<?php echo esc_url($official_website_link); ?>" target="_blank">More Information<span>&rarr;</span></a>
                                </div>
                            </div>
                            <?php
                            $club_banner = get_field('club_banner');
                            if ($club_banner): ?>
                                <img loading="lazy"
                                    class="club-promo__hero-image object-fit-cover-picture__img"
                                    src="<?php echo esc_url($club_banner['url']); ?>"
                                    alt="<?php echo esc_attr($club_banner['alt']); ?>">
                            <?php endif; ?>
                        </div>

                        <div class="club-news-container">
                              <div class="news-header">
                                <h2>Latest Club News</h2>
                                <a href="<?php echo home_url('/category/' . $club_slug); ?>">More News</a>
                            </div>
							
							
                            <div class="club-post-grid">
                                <?php
                                $args = array(
                                    'post_type' => 'post',
                                    'posts_per_page' => 4,
									'category_name' => $club_slug
                                );
                                $query = new WP_Query($args);
                                if ($query->have_posts()):
                                    while ($query->have_posts()): $query->the_post(); ?>
                                        <div class="club-post-item">
                                            <a href="<?php the_permalink(); ?>">
                                                <div class="club-post-image">
                                                    <?php if (has_post_thumbnail()) {
                                                        the_post_thumbnail('medium');
                                                    } ?>
                                                </div>
                                            </a>
											  <!-- Category -->
                    <div class="club-post-category">
                        <?php
                        $categories = get_the_category();
                        if (!empty($categories)) {
                            echo '<a href="' . esc_url(get_category_link($categories[0]->term_id)) . '" class="club-post-cat">' . esc_html($categories[0]->name) . '</a>';
                        }
                        ?>
                    </div>
                                            <a href="<?php the_permalink(); ?>" class="club-post-title"><?php the_title(); ?></a>
                                        </div>
                                <?php endwhile;
                                    wp_reset_postdata();
                                endif;
                                ?>
                            </div>
                        </div>


                        <div class="club-video-container">
                            <h2>Latest Club Video</h2>
                            <div class="club-video-grid">
                                <?php



                                $args = [
                                    'post_type'      => 'Video',
                                    'posts_per_page' => -1,
                                    'meta_query'     => [
                                        [
                                            'key'     => 'video_category',
                                            'value'   => $club_slug,
                                            'compare' => '='
                                        ]
                                    ]
                                ];

                                $query = new WP_Query($args);
                                if ($query->have_posts()):
                                    while ($query->have_posts()): $query->the_post();
                                        $title = get_field('title');
                                        $category = get_field('video_category');
                                        $video = get_field('video');

                                ?>

                                        <div class="club-video-item">
                                            <a href="<?php the_permalink(); ?>">
                                                <div class="club-video">
                                                    <?php echo $video; ?>
                                                </div>
                                                <a href="<?php the_permalink(); ?>" class="video-overlay-link"></a>
                                            </a>
                                            <div class="club-video-meta-category"><?php echo esc_html($category); ?></div>
                                            <a href="<?php the_permalink(); ?>" class="club-post-title"><?php echo esc_html($title); ?></a>

                                        </div>
                                <?php endwhile;
                                    wp_reset_postdata();
                                endif;
                                ?>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="squad" role="tabpanel" aria-labelledby="squad-tab">
                <div class="sc-squad-container">
                    <?php if (!empty($grouped_players)): ?>
                        <?php foreach ($grouped_players as $position => $players): ?>
                            <h2 class="sc-position"><?php echo esc_html($position); ?></h2>
                            <div class="sc-player-card-wrapper">

                                <?php foreach ($players as $player): ?>
                                    <?php $name_parts = explode(' ', $player->name); ?>

                                    <div class="sc-player-card">
                                        <div class="sc-player-card-top">
                                            <div class="sc-player-stats">
                                                <div class="sc-stat-box">Appearances<br><b><?php echo esc_html($player->appearances ?? 0); ?></b></div>
                                                <div class="sc-stat-box">Clean sheets<br><b><?php echo esc_html($player->clean_sheets ?? 0); ?></b></div>
                                                <div class="sc-stat-box">Saves<br><b><?php echo esc_html($player->saves ?? 0); ?></b></div>
                                                <div class="sc-stat-box">Goals Conceded<br><b><?php echo esc_html($player->goals_conceded ?? 0); ?></b></div>
                                            </div>
                                            <div class="sc-player-image">
                                                <img src="<?php echo esc_url($player->photo); ?>" alt="<?php echo esc_attr($player->name); ?>">
                                            </div>
                                        </div>

                                        <div class="sc-player-card-bottom">
                                            <h1><?php echo esc_html($player->name); ?></h1>
                                            <div class="sc-player-name">
                                                <span><?php echo esc_html($name_parts[0] ?? ''); ?></span>
                                                <span><?php echo esc_html($name_parts[1] ?? ''); ?></span>
                                                <span><?php echo esc_html("{$player->number} {$player->position}"); ?></span>
                                            </div>
                                            <div class="sc-player-country-row">
                                                <div class="sc-player-country">
                                                    <img src="<?php echo esc_url($player->flag ?? 'https://flagcdn.com/w40/gb.png'); ?>" alt="<?php echo esc_attr($player->nationality ?? 'England'); ?>">
                                                    <?php echo esc_html($player->nationality ?? 'England'); ?>
                                                </div>
                                                <a class="sc-profile-link" href="#">View Profile</a>
                                            </div>
                                        </div>
                                    </div>

                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="sc-no-data-message">Data not available</p>
                    <?php endif; ?>

                </div>
            </div>
            <div class="tab-pane fade" id="fixtures" role="tabpanel" aria-labelledby="results-tab">

                <?php

                // Replace 'your_fixtures_table' with your actual table name.
                $allFixtures = $wpdb->get_results(
                    $wpdb->prepare(
                        "SELECT * FROM wp_fixtures WHERE home_team_id = %d AND season = %s ORDER BY match_date ASC",
                        $club_id,
                        $season

                    )
                );
                ?>


                <?php if (!empty($allFixtures)) : ?>
                    <?php foreach ($allFixtures as $fixture) :
                        $home_team = esc_html($fixture->home_team);
                        $away_team = esc_html($fixture->away_team);
                        $match_time = date('H:i', strtotime($fixture->match_date));
                        $match_date = date('l j F Y', strtotime($fixture->match_date));
                    ?>
                        <div>
                            <div class="sc-match-date"><?php echo $match_date; ?></div>
                            <div class="sc-match-card">
                                <div class="sc-match-info">

                                    <!-- Left: Teams + Time -->
                                    <div class="sc-teams">
                                        <span class="sc-team"><?php echo $home_team; ?></span>
                                        <!-- <img src="https://resources.premierleague.com/premierleague/badges/t3.png" class="sc-badge" alt="?php echo $home_team; ?"> -->
                                        <div class="sc-match-time"><?php echo $match_time; ?></div>
                                        <!-- <img src="https://resources.premierleague.com/premierleague/badges/t3.png" class="sc-badge" alt="?php echo $away_team; ?"> -->
                                        <span class="sc-team"><?php echo $away_team; ?></span>
                                    </div>

<!--                                     <div class="sc-stadium">
                                        <span class="sc-eye-icon">👁️</span>
                                        <span>Old Trafford , Manchester</span>

                                    </div> -->

                                    <!-- Right: Quick View -->
                                    <div class="sc-quick-view">
                                        <button>Quick View</button>
                                        <span class="sc-arrow">→</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p>No fixtures found for this club.</p>
                <?php endif; ?>

            </div>

            <div class="tab-pane fade" id="stats" role="tabpanel" aria-labelledby="stats-tab">
                <?php
                global $wpdb;
                $table = $wpdb->prefix . 'team_statistics';

                // Fetch selected values from URL or default values
                $league_id = isset($_GET['league_id']) ? intval($_GET['league_id']) : 253;
                $season = isset($_GET['season']) ? intval($_GET['season']) : date('Y');
                $club_id = isset($club_id) ? $club_id : 1; // Make sure $club_id is defined

                // Get available seasons
                $seasons = $wpdb->get_col("SELECT DISTINCT season FROM $table ORDER BY season DESC");

                // Get available leagues
                $leagues = $wpdb->get_results("SELECT DISTINCT league_id, league_name FROM $table WHERE league_id IS NOT NULL ORDER BY league_name ASC");

                // Get team statistics based on selected filters
                $teams_statistics = $wpdb->get_results(
                    $wpdb->prepare(
                        "SELECT * FROM $table WHERE league_id = %d AND season = %d AND team_id = %d ORDER BY league_name ASC",
                        $league_id,
                        $season,
                        $club_id
                    )
                );
                ?>

                <div class="sc-stats-section">
                    <div class="sc-stats-section-title">
						<h1>
							Team Stats
						</h1>
					</div>

                    <!-- Filter Form -->
                    <form method="get" id="stats-filter-form" class="sc-stats-filters">
                        <!-- Preserve other query parameters -->
                        <?php foreach ($_GET as $key => $value): ?>
                            <?php if (!in_array($key, ['league_id', 'season'])): ?>
                                <input type="hidden" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($value); ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <select name="league_id" id="league-select">
                            <?php foreach ($leagues as $league): ?>
                                <option value="<?php echo esc_attr($league->league_id); ?>" <?php selected($league_id, $league->league_id); ?>>
                                    <?php echo esc_html($league->league_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="season" id="season-select">
                            <?php foreach ($seasons as $s): ?>
                                <option value="<?php echo esc_attr($s); ?>" <?php selected($season, $s); ?>>
                                    <?php echo esc_html($s); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>

                    <!-- JavaScript for auto-submit on change -->
                    <script>
                        document.getElementById('league-select').addEventListener('change', function() {
                            document.getElementById('stats-filter-form').submit();
                        });
                        document.getElementById('season-select').addEventListener('change', function() {
                            document.getElementById('stats-filter-form').submit();
                        });
                    </script>

                    <!-- Stats Display -->
                    <?php if (!empty($teams_statistics)):
                        $team = $teams_statistics[0];
                    ?>
                        <div class="sc-stats-row">
                            <div><span class="stats-row-field">Games Played</span> <span class="stats-row-value"><?php echo $team->games_played ?></span></div>
                            <div><span class="stats-row-field">Wins</span> <span class="stats-row-value"><?php echo $team->wins ?></span></div>
                            <div><span class="stats-row-field">Draws</span> <span class="stats-row-value"><?php echo $team->draws ?></span></div>
                            <div><span class="stats-row-field">Losses</span> <span class="stats-row-value"><?php echo $team->losses ?></span></div>
                        </div>

                        <div class="sc-stats-column">
                            <div><span class="stats-column-field">Goals For</span> <span class="stats-column-value"><?php echo $team->goals_for ?></span></div>
                            <div><span class="stats-column-field">Goals Against</span> <span class="stats-column-value"><?php echo $team->goals_against ?></span></div>
                            <div><span class="stats-column-field">Clean Sheets</span> <span class="stats-column-value"><?php echo $team->clean_sheet ?></span></div>
                            <div><span class="stats-column-field">Failed to Score</span> <span class="stats-column-value"><?php echo $team->failed_to_score ?></span></div>
                            <div><span class="stats-column-field">Penalties Scored</span> <span class="stats-column-value"><?php echo $team->penalties_scored ?></span></div>
                            <div><span class="stats-column-field">Penalties Missed</span> <span class="stats-column-value"><?php echo $team->penalties_missed ?></span></div>
                        </div>
                    <?php else: ?>
                        <div style="padding:10px">
                            <p>No data found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="tab-pane fade" id="tickets" role="tabpanel" aria-labelledby="tickets-tab">
                <div class="sc-ticket-info">
                    <h1>
                        <?php echo get_field('ticket_title'); ?>
                    </h1>
                    <div>
                        <?php echo get_field('ticket_description'); ?>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="stadium" role="tabpanel" aria-labelledby="stadium-tab">

                <div class="sc-statium-information">
                    <?php if (get_field('stadium_title')) : ?>
                        <h1><?php the_field('stadium_title'); ?></h1>
                    <?php endif; ?>

                    <div class="sc-statium-info">
                        <?php
                        $stadium_image = get_field('stadium_image');
                        $stadium_description = get_field('stadium_description');
                        ?>

                        <?php if ($stadium_image || $stadium_description): ?>
                            <div class="sc-stadium-img">
                                <?php if ($stadium_image): ?>
                                    <img src="<?= esc_url($stadium_image['url']); ?>" alt="<?= esc_attr($stadium_image['alt']); ?>">
                                <?php endif; ?>
                            </div>

                            <div class="sc-stadium-desc">
                                <?php if ($stadium_description): ?>
                                    <?= wp_kses_post($stadium_description); ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>


        </div>


        <!-- ===============================       Sponsosr         ========================================== -->
        <div class="footer-sponsors">
            <ul class="footer-sponsors__list">
                <li class="footer-sponsors__sponsor ">
                    <a class="footer-sponsors__link" href="https://www.home.barclays" target="_blank">
                        <picture class="footer-sponsors__sponsor-image picture ">
                            <source class="footer-sponsors__image"
                                srcset="https://resources.premierleague.pulselive.com/photo-resources/2023/01/26/11fe030b-2b2e-41ed-8f34-be72a8403ea0/Barclays_Sponsor.png?width=115&amp;height=40, https://resources.premierleague.pulselive.com/photo-resources/2023/01/26/11fe030b-2b2e-41ed-8f34-be72a8403ea0/Barclays_Sponsor.png?width=230&amp;height=80 2x"
                                media="">
                            <img loading="lazy" class="footer-sponsors__image picture__img"
                                src="https://resources.premierleague.pulselive.com/photo-resources/2023/01/26/11fe030b-2b2e-41ed-8f34-be72a8403ea0/Barclays_Sponsor.png?width=115&amp;height=40"
                                alt="Barclays_Sponsor">
                        </picture>

                        <span class="footer-sponsors__sponsor-text">Official Bank</span>
                    </a>
                </li>

                <li class="footer-sponsors__sponsor ">
                    <a class="footer-sponsors__link" href="https://www.coca-cola.com/gb/en" target="_blank">
                        <picture class="footer-sponsors__sponsor-image picture ">
                            <source class="footer-sponsors__image"
                                srcset="https://resources.premierleague.pulselive.com/photo-resources/2025/05/31/6e1736ce-16e4-48d4-bd0d-669d2860837a/CocaCola_2526_Partner.png?width=115&amp;height=40, https://resources.premierleague.pulselive.com/photo-resources/2025/05/31/6e1736ce-16e4-48d4-bd0d-669d2860837a/CocaCola_2526_Partner.png?width=230&amp;height=80 2x"
                                media="">
                            <img loading="lazy" class="footer-sponsors__image picture__img"
                                src="https://resources.premierleague.pulselive.com/photo-resources/2025/05/31/6e1736ce-16e4-48d4-bd0d-669d2860837a/CocaCola_2526_Partner.png?width=115&amp;height=40"
                                alt="CocaCola_2526_Partner">
                        </picture>

                        <span class="footer-sponsors__sponsor-text">Official Soft Drink</span>
                    </a>
                </li>

                <li class="footer-sponsors__sponsor ">
                    <a class="footer-sponsors__link" href="https://puma.com/" target="_blank">
                        <picture class="footer-sponsors__sponsor-image picture ">
                            <source class="footer-sponsors__image"
                                srcset="https://resources.premierleague.pulselive.com/photo-resources/2025/05/31/d21e3416-d06d-47f4-8b41-969545e8b6c8/Puma_2526_Partner.png?width=115&amp;height=40, https://resources.premierleague.pulselive.com/photo-resources/2025/05/31/d21e3416-d06d-47f4-8b41-969545e8b6c8/Puma_2526_Partner.png?width=230&amp;height=80 2x"
                                media="">
                            <img loading="lazy" class="footer-sponsors__image picture__img"
                                src="https://resources.premierleague.pulselive.com/photo-resources/2025/05/31/d21e3416-d06d-47f4-8b41-969545e8b6c8/Puma_2526_Partner.png?width=115&amp;height=40"
                                alt="Puma_2526_Partner">
                        </picture>

                        <span class="footer-sponsors__sponsor-text">Official Ball</span>
                    </a>
                </li>

                <li class="footer-sponsors__sponsor ">
                    <a class="footer-sponsors__link" href="https://sport.averydennison.com/" target="_blank">
                        <picture class="footer-sponsors__sponsor-image picture ">
                            <source class="footer-sponsors__image"
                                srcset="https://resources.premierleague.pulselive.com/photo-resources/2023/01/26/29bca766-5224-4166-b20b-3aac01e67fb9/AD_Sponsor.png?width=140&amp;height=45, https://resources.premierleague.pulselive.com/photo-resources/2023/01/26/29bca766-5224-4166-b20b-3aac01e67fb9/AD_Sponsor.png?width=280&amp;height=90 2x"
                                media="">
                            <img loading="lazy" class="footer-sponsors__image picture__img"
                                src="https://resources.premierleague.pulselive.com/photo-resources/2023/01/26/29bca766-5224-4166-b20b-3aac01e67fb9/AD_Sponsor.png?width=140&amp;height=45"
                                alt="AD_Sponsor">
                        </picture>

                        <span class="footer-sponsors__sponsor-text">Official Licensee</span>
                    </a>
                </li>

                <li class="footer-sponsors__sponsor ">
                    <a class="footer-sponsors__link" href="https://www.footballmanager.com/" target="_blank">
                        <picture class="footer-sponsors__sponsor-image picture ">
                            <source class="footer-sponsors__image"
                                srcset="https://resources.premierleague.pulselive.com/photo-resources/2024/06/10/6547dca8-babf-49e5-95d5-ec4bb1744248/FootballManager_Logo.png?width=115&amp;height=40, https://resources.premierleague.pulselive.com/photo-resources/2024/06/10/6547dca8-babf-49e5-95d5-ec4bb1744248/FootballManager_Logo.png?width=230&amp;height=80 2x"
                                media="">
                            <img loading="lazy" class="footer-sponsors__image picture__img"
                                src="https://resources.premierleague.pulselive.com/photo-resources/2024/06/10/6547dca8-babf-49e5-95d5-ec4bb1744248/FootballManager_Logo.png?width=115&amp;height=40"
                                alt="FootballManager_Logo">
                        </picture>

                        <span class="footer-sponsors__sponsor-text">Official Licensee</span>
                    </a>
                </li>

                <li class="footer-sponsors__sponsor ">
                    <a class="footer-sponsors__link" href="https://rezzil.com/" target="_blank">
                        <picture class="footer-sponsors__sponsor-image picture ">
                            <source class="footer-sponsors__image"
                                srcset="https://resources.premierleague.pulselive.com/photo-resources/2024/06/01/f620e214-5330-4021-b382-183e6b564a64/Rezzil_Logo.png?width=115&amp;height=40, https://resources.premierleague.pulselive.com/photo-resources/2024/06/01/f620e214-5330-4021-b382-183e6b564a64/Rezzil_Logo.png?width=230&amp;height=80 2x"
                                media="">
                            <img loading="lazy" class="footer-sponsors__image picture__img"
                                src="https://resources.premierleague.pulselive.com/photo-resources/2024/06/01/f620e214-5330-4021-b382-183e6b564a64/Rezzil_Logo.png?width=115&amp;height=40"
                                alt="Rezzil_Logo">
                        </picture>

                        <span class="footer-sponsors__sponsor-text">Official Licensee</span>
                    </a>
                </li>

                <li class="footer-sponsors__sponsor ">
                    <a class="footer-sponsors__link" href="https://sorare.com" target="_blank">
                        <picture class="footer-sponsors__sponsor-image picture ">
                            <source class="footer-sponsors__image"
                                srcset="https://resources.premierleague.pulselive.com/photo-resources/2024/10/28/cf59f725-738f-4a56-b9cf-5e730101f9d1/SorareSponsor_New.png?width=115&amp;height=40, https://resources.premierleague.pulselive.com/photo-resources/2024/10/28/cf59f725-738f-4a56-b9cf-5e730101f9d1/SorareSponsor_New.png?width=230&amp;height=80 2x"
                                media="">
                            <img loading="lazy" class="footer-sponsors__image picture__img"
                                src="https://resources.premierleague.pulselive.com/photo-resources/2024/10/28/cf59f725-738f-4a56-b9cf-5e730101f9d1/SorareSponsor_New.png?width=115&amp;height=40"
                                alt="SorareSponsor_New">
                        </picture>

                        <span class="footer-sponsors__sponsor-text">Official Licensee</span>
                    </a>
                </li>

                <li class="footer-sponsors__sponsor ">
                    <a class="footer-sponsors__link" href="https://uk.topps.com/" target="_blank">
                        <picture class="footer-sponsors__sponsor-image picture ">
                            <source class="footer-sponsors__image"
                                srcset="https://resources.premierleague.pulselive.com/photo-resources/2025/05/31/5b1c886f-e3b5-461d-b764-054b0ccffcb9/Topps_2526_Partner.png?width=115&amp;height=40, https://resources.premierleague.pulselive.com/photo-resources/2025/05/31/5b1c886f-e3b5-461d-b764-054b0ccffcb9/Topps_2526_Partner.png?width=230&amp;height=80 2x"
                                media="">
                            <img loading="lazy" class="footer-sponsors__image picture__img"
                                src="https://resources.premierleague.pulselive.com/photo-resources/2025/05/31/5b1c886f-e3b5-461d-b764-054b0ccffcb9/Topps_2526_Partner.png?width=115&amp;height=40"
                                alt="Topps_2526_Partner">
                        </picture>

                        <span class="footer-sponsors__sponsor-text">Official Licensee</span>
                    </a>
                </li>
            </ul>
        </div>

<?php endwhile;
else :
    echo '<p>No post found.</p>';
endif;
?>
<?php get_footer(); ?>