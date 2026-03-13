<?php

// TABLES
global $wpdb;
$fixtures_table = $wpdb->prefix . 'fixtures';
$team_statistics_table = $wpdb->prefix . 'team_statistics';
$squads_table = $wpdb->prefix .  'squads';
$standings_table = $wpdb->prefix . 'standings';
$leagues_table = $wpdb->prefix . 'leagues';
$player_stats_table = $wpdb->prefix . 'player_stats';



// =================  FOR HOME PAGE    =================== //

// GET ALL WEEKLY LEAGUE FIXTURES
function  get_all_weekly_fixtures()
{
    global $wpdb, $fixtures_table;
    $season = date('Y');
    // Fetch current week fixtures
    $fixtures = $wpdb->get_results($wpdb->prepare("
        SELECT *, WEEK(`match_date`, 1) AS week_number 
        FROM `$fixtures_table` 
        WHERE `season` = %s
          AND WEEK(`match_date`, 1) = WEEK(CURDATE(), 1) 
          AND YEAR(`match_date`) = YEAR(CURDATE()) 
        ORDER BY `match_date` ASC LIMIT 4
    ", $season));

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
                    <h1 class="fc-week-title">Rodada <?= esc_html($fixtures[0]->week_number) ?></h1>
                </div>

                <div>
                    <p class="fc-message">Todos os horários são exibidos no seu fuso horário</p>
                </div>

                <?php foreach ($grouped_by_day as $match_date => $matches): ?>
                    <div class="fc-fixture-day">
                        <?= esc_html($match_date) ?>
                    </div>
                    <?php foreach ($matches as $match): ?>
                        <div class="fc-fixtures-info">
                            <div class="fc-home-team-name">
                                <span><?= esc_html($match->home_team) ?></span>
                                 <img class="sc-badge" src="<?= esc_url($match->home_team_logo); ?>" alt="<?= esc_attr($match->home_team); ?>">
                            </div>
                            <div class="fc-time">
                                <span> <?= esc_html(date('H:i', strtotime($match->match_date))) ?></span>
                            </div>
                            <div class="fc-away-team-name">
                                 <img class="sc-badge" src="<?= esc_url($match->away_team_logo); ?>" alt="<?= esc_attr($match->home_team); ?>">
                                <span> <?= esc_html($match->away_team) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>

                <div class="slp-view-more-btn">
                    <a href="matches"> Ver Mais
                    </a>
                </div>

            </div>
        </div>
    <?php else: ?>
        <p>Nenhuma partida encontrada para esta semana.</p>
    <?php endif; ?>

    <?php
}

add_shortcode('weekly_fixtures', 'get_all_weekly_fixtures');

//  GET TOP 5 TEAM STANDING 
function get_current_standings()

{

    global $wpdb, $standings_table;
    $season = date('Y');
    // Fetch current week fixtures
    $league_id = 253;

    // Get standings for selected season and league
    $standings = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $standings_table WHERE season = %d AND league_id = %d ORDER BY `rank` ASC LIMIT 5",
        $season,
        $league_id
    ));

    if ($standings):
    ?>
        <div class="slp-match-fixtures-container">
            <div class="fc-fixtures-card">
                <div class="stp-standings-table">
                    <table class="stp-table">
                        <thead>
                            <tr class="stp-table-header">
                                <th>Rank</th>
                                <th>Club</th>
                                <th>Points</th>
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
                                        <td><?php echo esc_html($row->goal_differential); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="10">No standings data found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="slp-view-more-btn">
                    <a href="standings"> Ver Mais
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <p>Nenhuma partida encontrada para esta semana.</p>
    <?php endif; ?>

<?php
}

add_shortcode('get_standings', 'get_current_standings');


// ==================  FOR LEAGUE PAGE   ================ //
// WEEKLY LEAGUE FIXTURES
function get_all_weekly_league_fixtures()
{
    global $wpdb, $fixtures_table;

    // Check if we're on a taxonomy archive page
    $term = get_queried_object();
    if (!$term || !isset($term->term_id)) {
        return '<p>No league context found.</p>';
    }

    // Get league_id from ACF (attached to the taxonomy term)
    $league_id = get_field('league_id', $term);
    if (!$league_id) {
        return '<p>No league ID found for this term.</p>';
    }

    // Current season
    $season = date('Y');

    // Get current week fixtures for this league
   $fixtures = $wpdb->get_results($wpdb->prepare("
        SELECT *, WEEK(`match_date`, 1) AS week_number 
        FROM `$fixtures_table` 
        WHERE `season` = %s
          AND `league_id` = %d
          AND WEEK(`match_date`, 1) = WEEK(CURDATE(), 1) 
          AND YEAR(`match_date`) = YEAR(CURDATE()) 
        ORDER BY `match_date` ASC 
    ", $season, $league_id));

    if (!$fixtures) {
        return '<p>Nenhum jogo encontrado nesta semana nesta liga.</p>';
    }

    // Group fixtures by match day
    $grouped_by_day = [];
    foreach ($fixtures as $fixture) {
        $date = date('l j F', strtotime($fixture->match_date));
        $grouped_by_day[$date][] = $fixture;
    }

    // Start output buffering
    ob_start();
?>
    <div class="slp-match-fixtures-container">
        <div class="fc-fixtures-card">
            <div class="fc-card-header">
                <img loading="lazy" decoding="async" width="40" height="60"
                    src="https://futeboleua.com.br/application/wp-content/uploads/2025/03/competition_4_small.png"
                    class="attachment-full size-full wp-image-40644" alt="">
                <h1 class="fc-week-title">Rodada <?= esc_html($fixtures[0]->week_number) ?></h1>
            </div>

            <div>
                <p class="fc-message">Todos os horários exibidos estão no seu horário local.</p>
            </div>

            <?php foreach ($grouped_by_day as $match_date => $matches): ?>
                <div class="fc-fixture-day"><?= esc_html($match_date) ?></div>
                <?php foreach ($matches as $match): ?>
                    <div class="fc-fixtures-info">
                        <div class="fc-home-team-name">
                            <span><?= esc_html($match->home_team) ?></span>
                            <img class="sc-badge" src="<?= esc_url($match->home_team_logo); ?>" alt="<?= esc_attr($match->home_team); ?>">
                        </div>
                        <div class="fc-time">
                            <span><?= esc_html(date('H:i', strtotime($match->match_date))) ?></span>
                        </div>
                        <div class="fc-away-team-name">
                            <img class="sc-badge" src="<?= esc_url($match->away_team_logo); ?>" alt="<?= esc_attr($match->home_team); ?>">
                            <span><?= esc_html($match->away_team) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>

            <div class="slp-view-more-btn">
                <a href="/matches">Ver Mais</a>
            </div>
        </div>
    </div>
<?php
    return ob_get_clean();
}
add_shortcode('weekly_league_fixtures', 'get_all_weekly_league_fixtures');


// FOR TOP SCCORES
function top_scorers_shortcode($atts)
{
    global $wpdb;

    // Get current term object (for taxonomy pages)
    $term = get_queried_object();
    if (!$term || !isset($term->term_id)) {
        return '<p>Nenhum termo encontrado.</p>';
    }

    // Get ACF field from the term (replace 'your_taxonomy' if needed)
    $league_id = get_field('league_id', $term);
    if (!$league_id) return '<p>Nenhum ID de liga encontrado.</p>';

    // Get the current season (adjust as needed)
    $season = date('Y');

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

    ob_start(); ?>
    <div class="slp-top-scorer-player">
        <?php if (!empty($top_goals)) : ?>
            <?php foreach ($top_goals as $player) : ?>
                <div class="stat-column">
                    <p class="stat-heading">Gols</p>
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
                <p>Nenhum dado de artilharia disponível.</p>
            </div>
        <?php endif; ?>
    </div>
<?php
    return ob_get_clean();
}
add_shortcode('top_scorers', 'top_scorers_shortcode');

// LEAGUE STANDING
function league_standings_shortcode()
{
    global $wpdb, $standings_table;

    // Get current taxonomy term
    $term = get_queried_object();
    if (!$term || !isset($term->term_id)) {
        return '<p>No league context found.</p>';
    }

    // Get league ID from ACF field on taxonomy term
    $league_id = get_field('league_id', $term);
    if (!$league_id) {
        return '<p>No league ID found for this term.</p>';
    }

    // Get current season (adjust if needed)
    $season = date('Y');

    // Fetch standings
    $standings = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $standings_table WHERE season = %d AND league_id = %d ORDER BY `rank` ASC",
        $season,
        $league_id
    ));

    // Start output buffering
    ob_start();
?>
    <div class="stp-league-standings-container">
        <div class="stp-standings-wrapper">
            <div class="stp-standings-table">
                <table class="stp-table">
                    <thead>
                        <tr class="stp-table-header">
                            <th>Rank</th>
                            <th>Club</th>
                            <th>Points</th>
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
                                        <?php if ($logo): ?>
                                            <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($row->club); ?> Logo" width="20" height="20" style="vertical-align:middle; margin-right:5px;">
                                        <?php endif; ?>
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
<?php

    return ob_get_clean();
}
add_shortcode('league_standings', 'league_standings_shortcode');



// =================== FOR CLUB OR TEAMS ================== //

// CLUB FIXTURES
function club_fixtures_shortcode($atts)
{
    global $wpdb, $fixtures_table;
    if (!is_singular()) return '';

    global $wpdb;

    // Get the club ID from ACF
    $club_id = get_field('club_id');
    if (!$club_id) return '<p>No club ID found.</p>';

    // Get the current season - you may hardcode or get this dynamically
    $season = date('Y'); // Adjust if your season logic is different


    ob_start();

    $allFixtures = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM $fixtures_table WHERE home_team_id = %d AND season = %s ORDER BY match_date ASC",
            $club_id,
            $season
        )
    );
?>

    <?php if (!empty($allFixtures)) : ?>
        <?php foreach ($allFixtures as $fixture) :
            $home_team = esc_html($fixture->home_team);
            $away_team = esc_html($fixture->away_team);
            $home_team_logo = esc_url($fixture->home_team_logo);
            $away_team_logo = esc_url($fixture->away_team_logo);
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
                            <img src="<?php echo $home_team_logo; ?>" class="sc-badge" alt="<?php echo $home_team; ?>">
                            <div class="sc-match-time"><?php echo $match_time; ?></div>
                            <img src="<?php echo $away_team_logo; ?>" class="sc-badge" alt="<?php echo $away_team; ?>">
                            <span class="sc-team"><?php echo $away_team; ?></span>
                        </div>

                        <!-- Right: Quick View -->
                        <div class="sc-quick-view">
                            <button>Visualização Rápida</button>
                            <span class="sc-arrow">→</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p>No fixtures found for this club.</p>
    <?php endif; ?>

<?php
    return ob_get_clean();
}
add_shortcode('club_fixtures', 'club_fixtures_shortcode');

// CLUB WEEKLY FIXTURES
function weekly_club_fixtures_shortcode($atts)
{
    // Only run on single club pages
    if (!is_singular()) return '';

    global $wpdb, $fixtures_table;

    // Get the club ID from ACF
    $club_id = get_field('club_id');
    if (!$club_id) return '<p>No club ID found.</p>';

    // Get current season
    $season = date('Y');

    // Fetch fixtures for current week where this club is home team
    $fixtures = $wpdb->get_results($wpdb->prepare("
        SELECT *, WEEK(`match_date`, 1) AS week_number
        FROM `$fixtures_table`
        WHERE `home_team_id` = %d
          AND `season` = %s
          AND WEEK(`match_date`, 1) = WEEK(CURDATE(), 1)
          AND YEAR(`match_date`) = YEAR(CURDATE())
        ORDER BY `match_date` ASC
    ", $club_id, $season));

    if (!$fixtures) return '<p>Nenhum jogo encontrado nesta semana.</p>';

    // Group fixtures by day
    $grouped_by_day = [];
    foreach ($fixtures as $fixture) {
        $date = date('l j F', strtotime($fixture->match_date));
        $grouped_by_day[$date][] = $fixture;
    }

    // Start output
    ob_start(); ?>
    <div class="fc-fixtures-card">
        <div class="fc-card-header">
            <img loading="lazy" decoding="async" width="40" height="60"
                src="https://futeboleua.com.br/application/wp-content/uploads/2025/03/competition_4_small.png"
                class="attachment-full size-full wp-image-40644" alt="">
            <h1 class="fc-week-title">Rodada <?= esc_html($fixtures[0]->week_number) ?></h1>
        </div>

        <div>
            <p class="fc-message">Todos os horários exibidos estão no seu horário local.</p>
        </div>

        <?php foreach ($grouped_by_day as $match_date => $matches): ?>
            <div class="fc-fixture-day"><?= esc_html($match_date) ?></div>
            <?php foreach ($matches as $match): ?>
                <div class="fc-fixtures-info">
                    <div class="fc-home-team-name">
                        <span><?= esc_html($match->home_team); ?></span>
                        <img class="sc-badge" src="<?= esc_url($match->home_team_logo); ?>" alt="<?= esc_attr($match->home_team); ?>">
                    </div>

                    <div class="fc-time">
                        <span><?= esc_html(date('H:i', strtotime($match->match_date))); ?></span>
                    </div>

                    <div class="fc-away-team-name">
                        <img class="sc-badge" src="<?= esc_url($match->away_team_logo); ?>" alt="<?= esc_attr($match->away_team); ?>">
                        <span><?= esc_html($match->away_team); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
<?php
    return ob_get_clean();
}
add_shortcode('weekly_club_fixtures', 'weekly_club_fixtures_shortcode');


// CLUB SQUADS
function club_squads_shortcode($atts)
{
    global $wpdb, $squads_table;

    // Only run on single club pages
    if (!is_singular()) return '';


    // Get the club ID from ACF
    $club_id = get_field('club_id');
    if (!$club_id) return '<p>No club ID found.</p>';



    $players = $wpdb->get_results(
        $wpdb->prepare("SELECT * FROM $squads_table WHERE team_id = %d ORDER BY position, age", $club_id)
    );



    if (empty($players)) {
        return '<p class="sc-no-data-message">Dados não disponíveis</p>';
    }



    $grouped_players = [];
    foreach ($players as $player) {
        $grouped_players[$player->position][] = $player;
    }


    ob_start(); ?>

    <div class="sc-squad-container">
        <?php foreach ($grouped_players as $position => $players): ?>
            <h2 class="sc-position"><?php echo esc_html($position); ?></h2>
            <div class="sc-player-card-wrapper">
                <?php foreach ($players as $player): ?>
                    <?php $name_parts = explode(' ', $player->name); ?>
                    <div class="sc-player-card">
                        <div class="sc-player-card-top">
                            <div class="sc-player-stats">
                                <div class="sc-stat-box">Partidas<br><b><?php echo esc_html($player->appearances ?? 0); ?></b></div>
                                <div class="sc-stat-box">Jogos sem sofreu gol<br><b><?php echo esc_html($player->clean_sheets ?? 0); ?></b></div>
                                <div class="sc-stat-box">Defesas<br><b><?php echo esc_html($player->saves ?? 0); ?></b></div>
                                <div class="sc-stat-box">Gols Sofridos<br><b><?php echo esc_html($player->goals_conceded ?? 0); ?></b></div>
                            </div>
                            <div class="sc-player-image">
                                <img src="<?php echo esc_url($player->photo); ?>" alt="<?php echo esc_attr($player->name); ?>">
                            </div>
                        </div>

                        <div class="sc-player-card-bottom">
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
                                <a class="sc-profile-link" href="#">Ver Perfil</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>

<?php
    return ob_get_clean();
}
add_shortcode('club_squads', 'club_squads_shortcode');


// CLUB STATS
function club_team_stats_shortcode($atts)
{
    global $wpdb, $team_statistics_table;

    // Only run on single club pages
    if (!is_singular()) return '';

    // Get the club ID from ACF only
    $club_id = get_field('club_id');
    if (!$club_id) return '<p>No club ID found.</p>';

    ob_start();

    // Get selected values from URL or default
    $league_id = isset($_GET['league_id']) ? intval($_GET['league_id']) : 253;
    $season = isset($_GET['season']) ? intval($_GET['season']) : date('Y');

    // Get available seasons
    $seasons = $wpdb->get_col("SELECT DISTINCT season FROM $team_statistics_table ORDER BY season DESC");

    // Get available leagues
    $leagues = $wpdb->get_results("SELECT DISTINCT league_id, league_name FROM $team_statistics_table WHERE league_id IS NOT NULL ORDER BY league_name ASC");

    // Get team statistics based on selected filters
    $teams_statistics = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM $team_statistics_table WHERE league_id = %d AND season = %d AND team_id = %d ORDER BY league_name ASC",
            $league_id,
            $season,
            $club_id
        )
    );
?>

    <div class="sc-stats-section">
        <div class="sc-stats-section-title">
            <h1>Estatísticas da Equipe</h1>
        </div>

        <!-- Filter Form -->
        <form method="get" id="stats-filter-form" class="sc-stats-filters">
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

        <script>
            document.getElementById('league-select').addEventListener('change', function() {
                document.getElementById('stats-filter-form').submit();
            });
            document.getElementById('season-select').addEventListener('change', function() {
                document.getElementById('stats-filter-form').submit();
            });
        </script>

        <?php if (!empty($teams_statistics)):
            $team = $teams_statistics[0];
        ?>
            <div class="sc-stats-row">
                <div><span class="stats-row-field">Jogos Jogados</span> <span class="stats-row-value"><?php echo $team->games_played ?></span></div>
                <div><span class="stats-row-field">Vitórias</span> <span class="stats-row-value"><?php echo $team->wins ?></span></div>
                <div><span class="stats-row-field">Empates</span> <span class="stats-row-value"><?php echo $team->draws ?></span></div>
                <div><span class="stats-row-field">Derrotas</span> <span class="stats-row-value"><?php echo $team->losses ?></span></div>
            </div>

            <div class="sc-stats-column">
                <div><span class="stats-column-field">Gols Pró</span> <span class="stats-column-value"><?php echo $team->goals_for ?></span></div>
                <div><span class="stats-column-field">Gols Contra</span> <span class="stats-column-value"><?php echo $team->goals_against ?></span></div>
                <div><span class="stats-column-field">Jogos sem sofreres gol</span> <span class="stats-column-value"><?php echo $team->clean_sheet ?></span></div>
                <div><span class="stats-column-field">Sem Marcar</span> <span class="stats-column-value"><?php echo $team->failed_to_score ?></span></div>
                <div><span class="stats-column-field">Pênaltis Marcados</span> <span class="stats-column-value"><?php echo $team->penalties_scored ?></span></div>
                <div><span class="stats-column-field">Pênaltis Perdidos</span> <span class="stats-column-value"><?php echo $team->penalties_missed ?></span></div>
            </div>
        <?php else: ?>
            <div style="padding:10px">
                <p>Nenhum dado encontrado.</p>
            </div>
        <?php endif; ?>
    </div>

<?php
    return ob_get_clean();
}
add_shortcode('club_team_stats', 'club_team_stats_shortcode');




// =================== FOR STANDING PAGE ==================//

// STANDINGS POINT 
function standings_table_shortcode($atts)
{
    ob_start();

    global $wpdb, $standings_table, $leagues_table;

    $default_league_id = 253;
    $current_year = date('Y');

    // Get values from query string
    $selected_league_id = isset($_GET['league_id']) ? intval($_GET['league_id']) : $default_league_id;
    $selected_season = isset($_GET['season']) ? intval($_GET['season']) : $current_year;

    // Get distinct seasons
    $seasons = $wpdb->get_col("SELECT DISTINCT season FROM $standings_table ORDER BY season DESC");

    // Get leagues for selected season
    $query = "
        SELECT DISTINCT s.league_id, l.name AS league_name
        FROM $standings_table s
        JOIN $leagues_table l ON s.league_id = l.league_id
        WHERE s.season = $selected_season
        ORDER BY league_name ASC
    ";
    $leagues = $wpdb->get_results($query);

    // Get standings
    $standings = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $standings_table WHERE season = %d AND league_id = %d ORDER BY `rank` ASC",
        $selected_season,
        $selected_league_id
    ));
?>

    <div class="stp-standings-container">
        <div class="stp-filter-wrapper">
            <form method="GET" action="" class="stp-filter-form">
                <select name="season" class="stp-filter-select-season" onchange="this.form.submit()">
                    <?php foreach ($seasons as $season): ?>
                        <option value="<?php echo esc_attr($season); ?>" <?php selected($season, $selected_season); ?>>
                            <?php echo esc_html($season); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="league_id" class="stp-filter-select-league" onchange="this.form.submit()">
                    <?php foreach ($leagues as $league): ?>
                        <option value="<?php echo esc_attr($league->league_id); ?>" <?php selected($selected_league_id, $league->league_id); ?>>
                            <?php echo esc_html($league->league_name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="stp-standings-wrapper">
            <div class="stp-standings-table">
                <table class="stp-table">
                    <thead>
                        <tr class="stp-table-header">
                            <th>Rank</th>
                            <th>Club</th>
                            <th>Points</th>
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
                        <?php if ($standings): ?>
                            <?php foreach ($standings as $row): ?>
                                <tr>
                                    <td><?php echo esc_html($row->rank); ?></td>
                                    <td class="stp-club-cell">
                                        <img src="<?php echo esc_url($row->club_logo); ?>" alt="<?php echo esc_attr($row->club); ?> Logo">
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
                        <?php else: ?>
                            <tr>
                                <td colspan="10">Nenhum dado de classificação encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php
    return ob_get_clean();
}
add_shortcode('standings_table', 'standings_table_shortcode');



// ==================  FOR MATCH PAGE  ====================== //

// ALL FIXTURES
function match_fixtures_shortcode()
{
    ob_start();

    global $wpdb, $fixtures_table;


    // GET and sanitize
    $selected_league_id = isset($_GET['league_id']) ? $_GET['league_id'] : 'all';
    $selected_club_id   = isset($_GET['club_id']) ? $_GET['club_id'] : 'all';
    $selected_date      = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

    $selected_league_id = ($selected_league_id !== 'all') ? intval($selected_league_id) : 'all';
    $selected_club_id   = ($selected_club_id !== 'all') ? intval($selected_club_id) : 'all';
    $selected_date      = sanitize_text_field($selected_date);

    // Week range
    $selected_timestamp = strtotime($selected_date);
    $week_day_number = date('N', $selected_timestamp);
    $monday_timestamp = strtotime("-" . ($week_day_number - 1) . " days", $selected_timestamp);
    $sunday_timestamp = strtotime("+6 days", $monday_timestamp);
    $start_date = date('Y-m-d 00:00:00', $monday_timestamp);
    $end_date   = date('Y-m-d 23:59:59', $sunday_timestamp);

    // Query building
    $where = [];
    $params = [];

    if ($selected_league_id !== 'all') {
        $where[] = 'league_id = %d';
        $params[] = $selected_league_id;
    }
    if ($selected_club_id !== 'all') {
        $where[] = '(home_team_id = %d OR away_team_id = %d)';
        $params[] = $selected_club_id;
        $params[] = $selected_club_id;
    }

    $where[] = 'match_date BETWEEN %s AND %s';
    $params[] = $start_date;
    $params[] = $end_date;

    $sql = "SELECT * FROM $fixtures_table";
    if (!empty($where)) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY match_date ASC';

    $query = $wpdb->prepare($sql, ...$params);
    $matches = $wpdb->get_results($query);

    // Fetch filters
    $leagues = $wpdb->get_results("SELECT DISTINCT league_id, league_name FROM $fixtures_table ORDER BY league_name ASC");

    $clubs = [];
    if ($selected_league_id !== 'all') {
        $clubs = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT DISTINCT home_team_id, home_team 
                 FROM `$fixtures_table` 
                 WHERE home_team_id IS NOT NULL AND league_id = %d 
                 ORDER BY home_team ASC",
                $selected_league_id
            )
        );
    }

?>
    <section class="mtp-section">
        <div class="mtp-container">
            <form method="get" id="mtp-filter-form" class="mtp-filter-bar" style="margin-bottom: 20px;">
                <div class="mtp-date-group">
                    <button class="mtp-nav-prev"><span>&lt;</span></button>
                    <span class="mtp-date-range"><?php echo date('M j', strtotime($start_date)) . ' - ' . date('M j', strtotime($end_date)); ?></span>
                    <button class="mtp-nav-next"><span>&gt;</span></button>
                </div>

                <select name="league_id">
                    <option value="all">Todas Competições</option>
                    <?php foreach ($leagues as $league): ?>
                        <option value="<?php echo esc_attr($league->league_id); ?>" <?php selected($selected_league_id, $league->league_id); ?>>
                            <?php echo esc_html($league->league_name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="club_id">
                    <option value="all">Todos Clubes</option>
                    <?php foreach ($clubs as $club): ?>
                        <option value="<?php echo esc_attr($club->home_team_id); ?>" <?php selected($selected_club_id, $club->home_team_id); ?>>
                            <?php echo esc_html($club->home_team); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <div class="mtp-day-section">
                <?php if (!empty($matches)): ?>
                    <?php
                    $current_date = '';
                    foreach ($matches as $match):
                        $match_day = date('Y-m-d', strtotime($match->match_date));

                        if ($current_date !== $match_day):
                            $current_date = $match_day;
                            echo '<h3 class="mtp-day-title">' . date('l, F j', strtotime($match_day)) . '</h3>';
                        endif;
                    ?>
                        <div class="mtp-match">
                            <div class="mtp-match-info">
                                <div class="mtp-team-home-team">
                                    <span><?php echo esc_html($match->home_team); ?></span>
                                    <?php if (!empty($match->home_team_logo)) : ?>
                                        <img src="<?php echo esc_url($match->home_team_logo); ?>" alt="Home Team Logo">
                                    <?php endif; ?>
                                </div>

                                <div class="mtp-schedule">
                                    <?php
                                    $match_timestamp = strtotime($match->match_date);
                                    if ($match->status === 'Match Finished'): ?>
                                        <div class="mtp-score"><?php echo is_numeric($match->home_goals) ? intval($match->home_goals) : '-'; ?></div>
                                        <div class="mtp-score"><?php echo is_numeric($match->away_goals) ? intval($match->away_goals) : '-'; ?></div>
                                    <?php else: ?>
                                        <div class="mtp-score"><?php echo date('H:i', $match_timestamp); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mtp-team-away-team">
                                    <?php if (!empty($match->away_team_logo)) : ?>
                                        <img src="<?php echo esc_url($match->away_team_logo); ?>" alt="Away Team Logo">
                                    <?php endif; ?>
                                    <span><?php echo esc_html($match->away_team); ?></span>
                                </div>
                            </div>

                            <div class="mtp-match-details">
                                <?php echo esc_html($match->league_name); ?><br />
                                <?php echo esc_html($match->league_country); ?><br />
                                <?php echo date('Y-m-d H:i', $match_timestamp); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="padding: 20px; color: #a00;">Nenhuma partida encontrada.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('mtp-filter-form');
            const leagueSelect = form.querySelector('select[name="league_id"]');
            const clubSelect = form.querySelector('select[name="club_id"]');
            const prevBtn = document.querySelector('.mtp-nav-prev');
            const nextBtn = document.querySelector('.mtp-nav-next');

            const defaultDate = new Date().toISOString().slice(0, 10);

            function updateURL(leagueId, clubId, date) {
                const url = new URL(window.location.href);
                url.searchParams.set('league_id', leagueId);
                url.searchParams.set('club_id', clubId);
                url.searchParams.set('date', date);
                window.location.href = url.toString();
            }

            function getCurrentDateParam() {
                const params = new URLSearchParams(window.location.search);
                return params.get('date') || defaultDate;
            }

            function ensureDefaultParams() {
                const params = new URLSearchParams(window.location.search);
                let changed = false;
                if (!params.has('league_id')) {
                    params.set('league_id', 'all');
                    changed = true;
                }
                if (!params.has('club_id')) {
                    params.set('club_id', 'all');
                    changed = true;
                }
                if (!params.has('date')) {
                    params.set('date', defaultDate);
                    changed = true;
                }
                if (changed) window.location.search = params.toString();
            }

            function updateWeek(offsetDays) {
                const currentDate = new Date(getCurrentDateParam());
                currentDate.setDate(currentDate.getDate() + offsetDays);
                const newDate = currentDate.toISOString().slice(0, 10);
                updateURL(leagueSelect.value || 'all', clubSelect.value || 'all', newDate);
            }

            leagueSelect.addEventListener('change', () => {
                updateURL(leagueSelect.value || 'all', clubSelect.value || 'all', getCurrentDateParam());
            });

            clubSelect.addEventListener('change', () => {
                updateURL(leagueSelect.value || 'all', clubSelect.value || 'all', getCurrentDateParam());
            });

            prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                updateWeek(-7);
            });

            nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                updateWeek(7);
            });

            ensureDefaultParams();
        });
    </script>

<?php
    return ob_get_clean();
}
add_shortcode('match_fixtures', 'match_fixtures_shortcode');


// =================== FOR PLAYER PAGE ======================== //
// ALL PLAYER 
function player_list_shortcode()
{
    ob_start();

    global $wpdb;
    $table_name = $wpdb->prefix . 'player_profiles';
    $players = $wpdb->get_results("SELECT * FROM $table_name ORDER BY name ASC");
?>

    <div class="player-list">
        <div class="player-header">
            <div class="player-col player">Player</div>
            <div class="player-col position">Position</div>
            <div class="player-col nationality">Nationality</div>
        </div>

        <?php
        if ($players) :
            foreach ($players as $player) :
                $image = $player->photo;
                $name = $player->name;
                $position = $player->position;
                $nationality = $player->nationality;
        ?>
                <div class="player-row">
                    <div class="player-col player">
                        <div style="display: flex; align-items: center;">
                            <?php if (!empty($image)) : ?>
                                <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($name); ?>" class="player-img" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; margin-right: 10px;">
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
        else :
            echo '<p>No players found.</p>';
        endif;
        ?>
    </div>

<?php
    return ob_get_clean();
}
add_shortcode('player_list', 'player_list_shortcode');


// ================== STATS PAGE ==========================//


function player_stats_shortcode($atts)
{
    ob_start();

    global $wpdb, $player_stats_table, $leagues_table;


    $default_league_id = 253;
    $current_year = date('Y');

    $selected_league_id = isset($_GET['league_id']) ? intval($_GET['league_id']) : $default_league_id;
    $selected_season = isset($_GET['season']) ? intval($_GET['season']) : $current_year;

    $seasons = $wpdb->get_col("SELECT DISTINCT season FROM $player_stats_table ORDER BY season DESC");

    $query = "
        SELECT DISTINCT s.league_id, l.name AS league_name
        FROM $player_stats_table s
        JOIN $leagues_table l ON s.league_id = l.league_id
        WHERE s.season = $selected_season
        ORDER BY league_name ASC
    ";
    $leagues = $wpdb->get_results($query);

    function get_top_players_by($stat_column, $season, $league_id, $limit = 5)
    {
        global $wpdb, $player_stats_table, $leagues_table;;


        $allowed_columns = ['goals', 'assists', 'key_passes', 'shots_on_target', 'accurate_passes', 'shot_conversion_ratio'];
        if (!in_array($stat_column, $allowed_columns)) {
            return [];
        }

        $query = $wpdb->prepare("
            SELECT player_name, player_image, team_name, $stat_column as stat
            FROM $player_stats_table
            WHERE season = %d AND league_id = %d
            ORDER BY $stat_column DESC
            LIMIT %d
        ", $season, $league_id, $limit);

        return $wpdb->get_results($query);
    }

    $top_goals    = get_top_players_by('goals', $selected_season, $selected_league_id);
    $top_assists  = get_top_players_by('assists', $selected_season, $selected_league_id);
    $top_keypass  = get_top_players_by('key_passes', $selected_season, $selected_league_id);
    $top_shots    = get_top_players_by('shot_conversion_ratio', $selected_season, $selected_league_id);
    $top_ontarget = get_top_players_by('shots_on_target', $selected_season, $selected_league_id);
    $top_touches  = get_top_players_by('accurate_passes', $selected_season, $selected_league_id);
?>

    <div class="player-stats-container">
        <section class="stats-filter-section">
            <h2 class="section-title">Estatísticas</h2>
            <div class="stats-navigation">
                <div class="stats-filters">
                    <form method="get" id="stats-filter-form" class="stats-filter-form">
                        <select name="season" onchange="document.getElementById('stats-filter-form').submit();">
                            <?php foreach ($seasons as $s): ?>
                                <option value="<?php echo esc_attr($s); ?>" <?php selected($selected_season, $s); ?>>
                                    <?php echo esc_html($s); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <select name="league_id" onchange="document.getElementById('stats-filter-form').submit();">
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

        <h3 class="heading-player-stats">Estatísticas do Jogador</h3>
        <section class="stats-grid-container">
            <?php
            $stats_data = [
                'Goals' => $top_goals,
                'Assistências' => $top_assists,
                'Passes decisivos' => $top_keypass
            ];
            foreach ($stats_data as $title => $players):
                if (empty($players)) continue;
            ?>
                <div class="stat-column">
                    <p class="stat-heading"><?php echo $title; ?></p>
                    <div>
                        <img src="<?php echo esc_url($players[0]->player_image); ?>" alt="<?php echo esc_attr($players[0]->player_name); ?>">
                    </div>
                    <div class="fist-top-featured-player goal">
                        <div class="player-info">
                            <h4><?php echo esc_html($players[0]->player_name); ?></h4>
                            <p><?php echo esc_html($players[0]->team_name); ?></p>
                        </div>
                        <div class="player-count"><?php echo esc_html($players[0]->stat); ?></div>
                    </div>
                    <div class="featured-player">
                        <ul class="player-list">
                            <?php for ($i = 1; $i < count($players); $i++): ?>
                                <li>
                                    <?php echo esc_html($players[$i]->player_name); ?>
                                    <span class="team"><?php echo esc_html($players[$i]->team_name); ?></span>
                                    <span class="count"><?php echo esc_html($players[$i]->stat); ?></span>
                                </li>
                            <?php endfor; ?>
                        </ul>
                        <a href="#" class="full-list-link">Full <?php echo $title; ?> List ></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="stats-grid-container">
            <?php
            $stats_data2 = [
                'Chutes' => $top_shots,
                'Chutes no Gol' => $top_ontarget,
                'Toques' => $top_touches
            ];
            foreach ($stats_data2 as $title => $players):
                if (empty($players)) continue;
            ?>
                <div class="stat-column">
                    <p class="stat-heading"><?php echo $title; ?></p>
                    <div>
                        <img src="<?php echo esc_url($players[0]->player_image); ?>" alt="<?php echo esc_attr($players[0]->player_name); ?>">
                    </div>
                    <div class="fist-top-featured-player goal">
                        <div class="player-info">
                            <h4><?php echo esc_html($players[0]->player_name); ?></h4>
                            <p><?php echo esc_html($players[0]->team_name); ?></p>
                        </div>
                        <div class="player-count"><?php echo esc_html($players[0]->stat); ?></div>
                    </div>
                    <div class="featured-player">
                        <ul class="player-list">
                            <?php for ($i = 1; $i < count($players); $i++): ?>
                                <li>
                                    <?php echo esc_html($players[$i]->player_name); ?>
                                    <span class="team"><?php echo esc_html($players[$i]->team_name); ?></span>
                                    <span class="count"><?php echo esc_html($players[$i]->stat); ?></span>
                                </li>
                            <?php endfor; ?>
                        </ul>
                        <a href="#" class="full-list-link">Full <?php echo $title; ?> List ></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    </div>

<?php
    return ob_get_clean();
}
add_shortcode('player_stats', 'player_stats_shortcode');
