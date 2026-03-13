<?php

/**
 * Template Name: Modelo de Página de Estatísticas
 * Description: Replica of MLS Player Stats section with exact layout
 */
get_header();
global $wpdb;
$table = $wpdb->prefix . 'player_stats';
$leagues_table = $wpdb->prefix . 'leagues';

$default_league_id =  253;
// Get current year
$current_year = date('Y');

$selected_league_id = isset($_GET['league_id']) ? intval($_GET['league_id']) : $default_league_id;
$selected_season = isset($_GET['season']) ? intval($_GET['season']) : $current_year;


// Get available seasons
$seasons = $wpdb->get_col("SELECT DISTINCT season FROM $table ORDER BY season DESC");


// Get available league 
$query = "
    SELECT DISTINCT s.league_id, l.name AS league_name
    FROM $table s
    JOIN $leagues_table l ON s.league_id = l.league_id
    WHERE s.season = $selected_season
    ORDER BY league_name ASC
";
$leagues = $wpdb->get_results($query);



// Function to get top players
function get_top_players_by($stat_column, $label, $season, $league_id, $limit = 5)
{
    global $wpdb;
    $table = $wpdb->prefix . 'player_stats';

    $allowed_columns = ['goals', 'assists', 'key_passes', 'shots_on_target', 'accurate_passes', 'shot_conversion_ratio'];
    if (!in_array($stat_column, $allowed_columns)) {
        return [];
    }

    $query = $wpdb->prepare("
        SELECT player_name, player_image, team_name, $stat_column as stat
        FROM $table
        WHERE season = %d AND league_id = %d
        ORDER BY $stat_column DESC
        LIMIT %d
    ", $season, $league_id, $limit);

    return $wpdb->get_results($query);
}


// Fetch stat groups
$top_goals    = get_top_players_by('goals', 'Goals', $selected_season, $selected_league_id);
$top_assists  = get_top_players_by('assists', 'Assists', $selected_season, $selected_league_id);
$top_keypass  = get_top_players_by('key_passes', 'Key Passes', $selected_season, $selected_league_id);
$top_shots    = get_top_players_by('shot_conversion_ratio', 'Shots', $selected_season, $selected_league_id);
$top_ontarget = get_top_players_by('shots_on_target', 'Shots on Target', $selected_season, $selected_league_id);
$top_touches  = get_top_players_by('accurate_passes', 'Touches', $selected_season, $selected_league_id);

?>

<div class="player-stats-container">
    <section class="stats-filter-section">
        <h2 class="section-title">Estatísticas</h2>
        <div class="stats-navigation">
            <div class="stats-filters">
                <form method="get" id="stats-filter-form" class="stats-filter-form">
                    <select name="season" id="season" onchange="document.getElementById('stats-filter-form').submit();">
                        <?php foreach ($seasons as $s) : ?>
                            <option value="<?php echo esc_attr($s); ?>" <?php selected($selected_season, $s); ?>>
                                <?php echo esc_html($s); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="league_id" id="league_id" class="stats-league-dropdown" onchange="document.getElementById('stats-filter-form').submit();">
                        <?php foreach ($leagues as $league): ?>
                            <option value="<?php echo esc_attr($league->league_id); ?>" <?php selected($selected_league_id, $league->league_id); ?>>
                                <?php echo esc_html($league->league_name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>

            </div>
        </div>
    </section>


    <h3 class="heading-player-stats">Player Stats</h2>
        <section class="stats-grid-container">
            <?php if (!empty($top_goals)) : ?>
                <div class="stat-column">
                    <p class="stat-heading">Gols</p>
                    <div>
                        <img src="<?php echo esc_url($top_goals[0]->player_image); ?>" alt="<?php echo esc_attr($top_goals[0]->player_name); ?>">
                    </div>
                    <div class="fist-top-featured-player goal">
                        <div class="player-info">
                            <h4><?php echo esc_html($top_goals[0]->player_name); ?></h4>
                            <p><?php echo esc_html($top_goals[0]->team_name); ?></p>
                        </div>
                        <div class="player-count"><?php echo esc_html($top_goals[0]->stat); ?></div>
                    </div>
                    <div class="featured-player">
                        <ul class="player-list">
                            <?php for ($i = 1; $i < count($top_goals); $i++) : ?>
                                <li>
                                    <?php echo esc_html($top_goals[$i]->player_name); ?>
                                    <span class="team"><?php echo esc_html($top_goals[$i]->team_name); ?></span>
                                    <span class="count"><?php echo esc_html($top_goals[$i]->stat); ?></span>
                                </li>
                            <?php endfor; ?>
                        </ul>
                        <a href="#" class="full-list-link">Lista Completa de Gols ></a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Assists Column -->
            <?php if (!empty($top_assists)) : ?>
                <div class="stat-column">
                    <p class="stat-heading">Assistências</p>
                    <div>
                        <img src="<?php echo esc_url($top_assists[0]->player_image); ?>" alt="<?php echo esc_attr($top_assists[0]->player_name); ?>">
                    </div>
                    <div class="fist-top-featured-player assist">
                        <div class="player-info">
                            <h4><?php echo esc_html($top_assists[0]->player_name); ?></h4>
                            <p><?php echo esc_html($top_assists[0]->team_name); ?></p>
                        </div>
                        <div class="player-count"><?php echo esc_html($top_assists[0]->stat); ?></div>
                    </div>

                    <div class="featured-player">

                        <ul class="player-list">
                            <?php for ($i = 1; $i < count($top_assists); $i++) : ?>
                                <li>
                                    <?php echo esc_html($top_assists[$i]->player_name); ?>
                                    <span class="team"><?php echo esc_html($top_assists[$i]->team_name); ?></span>
                                    <span class="count"><?php echo esc_html($top_assists[$i]->stat); ?></span>
                                </li>
                            <?php endfor; ?>
                        </ul>

                        <a href="#" class="full-list-link">Lista Completa de Assistências ></a>

                    </div>

                </div>
            <?php endif; ?>

            <!-- Key Passes Column -->
            <?php if (!empty($top_keypass)) : ?>
                <div class="stat-column">
                    <p class="stat-heading">Passes decisivos</p>
                    <div>
                        <img src="<?php echo esc_url($top_keypass[0]->player_image); ?>" alt="<?php echo esc_attr($top_keypass[0]->player_name); ?>">
                    </div>
                    <div class="fist-top-featured-player key-pass">
                        <div class="player-info">
                            <h4><?php echo esc_html($top_keypass[0]->player_name); ?></h4>
                            <p><?php echo esc_html($top_keypass[0]->team_name); ?></p>
                        </div>
                        <div class="player-count"><?php echo esc_html($top_keypass[0]->stat); ?></div>
                    </div>

                    <div class="featured-player">
                        <ul class="player-list">
                            <?php for ($i = 1; $i < count($top_keypass); $i++) : ?>
                                <li>
                                    <?php echo esc_html($top_keypass[$i]->player_name); ?>
                                    <span class="team"><?php echo esc_html($top_keypass[$i]->team_name); ?></span>
                                    <span class="count"><?php echo esc_html($top_keypass[$i]->stat); ?></span>
                                </li>
                            <?php endfor; ?>
                        </ul>

                        <a href="#" class="full-list-link">Lista Completa de Passes decisivos ></a>
                    </div>


                </div>
            <?php endif; ?>
        </section>

        <section class="stats-grid-container">
            <?php if (!empty($top_shots)) : ?>
                <div class="stat-column">
                    <p class="stat-heading">Chutes</p>
                    <div>
                        <img src="<?php echo esc_url($top_shots[0]->player_image); ?>" alt="<?php echo esc_attr($top_shots[0]->player_name); ?>">
                    </div>
                    <div class="fist-top-featured-player goal">
                        <div class="player-info">
                            <h4><?php echo esc_html($top_shots[0]->player_name); ?></h4>
                            <p><?php echo esc_html($top_shots[0]->team_name); ?></p>
                        </div>
                        <div class="player-count"><?php echo esc_html($top_shots[0]->stat); ?></div>
                    </div>


                    <div class="featured-player">
                        <ul class="player-list">
                            <?php for ($i = 1; $i < count($top_shots); $i++) : ?>
                                <li>
                                    <?php echo esc_html($top_shots[$i]->player_name); ?>
                                    <span class="team"><?php echo esc_html($top_shots[$i]->team_name); ?></span>
                                    <span class="count"><?php echo esc_html($top_shots[$i]->stat); ?></span>
                                </li>
                            <?php endfor; ?>
                        </ul>

                        <a href="#" class="full-list-link">Lista Completa de Chutes ></a>
                    </div>

                </div>
            <?php endif; ?>

            <?php if (!empty($top_ontarget)) : ?>
                <div class="stat-column">
                    <p class="stat-heading">Chutes no Gol</p>
                    <div>
                        <img src="<?php echo esc_url($top_ontarget[0]->player_image); ?>" alt="<?php echo esc_attr($top_ontarget[0]->player_name); ?>">
                    </div>
                    <div class="fist-top-featured-player assist">
                        <div class="player-info">
                            <h4><?php echo esc_html($top_ontarget[0]->player_name); ?></h4>
                            <p><?php echo esc_html($top_ontarget[0]->team_name); ?></p>
                        </div>
                        <div class="player-count"><?php echo esc_html($top_ontarget[0]->stat); ?></div>
                    </div>
                    <div class="featured-player">
                        <ul class="player-list">
                            <?php for ($i = 1; $i < count($top_ontarget); $i++) : ?>
                                <li>
                                    <?php echo esc_html($top_ontarget[$i]->player_name); ?>
                                    <span class="team"><?php echo esc_html($top_ontarget[$i]->team_name); ?></span>
                                    <span class="count"><?php echo esc_html($top_ontarget[$i]->stat); ?></span>
                                </li>
                            <?php endfor; ?>
                        </ul>

                        <a href="#" class="full-list-link">Lista Completa de Chutes no Gol ></a>
                    </div>

                </div>
            <?php endif; ?>

            <?php if (!empty($top_touches)) : ?>
                <div class="stat-column">
                    <p class="stat-heading">Toques</p>
                    <div>
                        <img src="<?php echo esc_url($top_touches[0]->player_image); ?>" alt="<?php echo esc_attr($top_touches[0]->player_name); ?>">
                    </div>
                    <div class="fist-top-featured-player key-pass">
                        <div class="player-info">
                            <h4><?php echo esc_html($top_touches[0]->player_name); ?></h4>
                            <p><?php echo esc_html($top_touches[0]->team_name); ?></p>
                        </div>
                        <div class="player-count"><?php echo esc_html($top_touches[0]->stat); ?></div>
                    </div>


                    <div class="featured-player">
                        <ul class="player-list">
                            <?php for ($i = 1; $i < count($top_touches); $i++) : ?>
                                <li>
                                    <?php echo esc_html($top_touches[$i]->player_name); ?>
                                    <span class="team"><?php echo esc_html($top_touches[$i]->team_name); ?></span>
                                    <span class="count"><?php echo esc_html($top_touches[$i]->stat); ?></span>
                                </li>
                            <?php endfor; ?>
                        </ul>

                        <a href="#" class="full-list-link">Lista Completa de Toques ></a>
                    </div>

                </div>
            <?php endif; ?>

        </section>
</div>
<?php get_footer(); ?>