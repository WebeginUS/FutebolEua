<?php

/**
 * Template Name: Modelo de Página de Classificação
 * Description: A Custom Page Template for WordPress
 */

get_header();
global $wpdb;
$standings_table = $wpdb->prefix . 'standings';
$leagues_table = $wpdb->prefix . 'leagues';

$default_league_id =  253;
// Get current year
$current_year = date('Y');

// Default/sanitized GET values
$selected_league_id = isset($_GET['league_id']) ? $_GET['league_id'] : $default_league_id;
$selected_season = isset($_GET['season']) ? intval($_GET['season']) : $current_year;


// Get distinct seasons from DB
$seasons = $wpdb->get_col("SELECT DISTINCT season FROM $standings_table ORDER BY season DESC");

// Get filter options
// $leagues = $wpdb->get_results("SELECT DISTINCT league_id, league_name FROM $standings_table ORDER BY league_name ASC");


// Get distinct league for filter option 
$query = "
    SELECT DISTINCT s.league_id, l.name AS league_name
    FROM $standings_table s
    JOIN $leagues_table l ON s.league_id = l.league_id
    WHERE s.season = $selected_season
    ORDER BY league_name ASC
";


$leagues = $wpdb->get_results($query);

// Get standings for selected season and league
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
                    <option value="<?php echo $season; ?>" <?php selected($season, $selected_season); ?>>
                        <?php echo $season; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="league_id" class="stp-filter-select-league" onchange="this.form.submit()">
                <!-- <option value="all">All Competitions</option> -->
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
                        <th>Posição</th>
                        <th>Clube</th>
                        <th>Pontos</th>
                        <th>PJ</th>
                        <th>V</th>
                        <th>D</th>
                        <th>E</th>
                        <th>G</th>
                        <th>GC</th>
                        <th>SG</th>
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



<?php get_footer(); ?>