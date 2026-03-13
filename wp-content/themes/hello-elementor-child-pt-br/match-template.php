<?php

/**
 * Template Name: Modelo de Página de Partidas
 * Description: A Custom Page Template for WordPress
 */

get_header();
global $wpdb;

$table_name = $wpdb->prefix . 'fixtures';

// Default/sanitized GET values
$selected_league_id = isset($_GET['league_id']) ? $_GET['league_id'] : 'all';
$selected_club_id   = isset($_GET['club_id']) ? $_GET['club_id'] : 'all';
$selected_date      = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Sanitize inputs
$selected_league_id = ($selected_league_id !== 'all') ? intval($selected_league_id) : 'all';
$selected_club_id   = ($selected_club_id !== 'all') ? intval($selected_club_id) : 'all';
$selected_date      = sanitize_text_field($selected_date);

// Build WHERE clause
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

// 7-day window: selected_date + 6 days
// $start_date = date('Y-m-d 00:00:00', strtotime($selected_date));
// $end_date   = date('Y-m-d 23:59:59', strtotime($selected_date . ' +6 days'));

// Get the start (Monday) and end (Sunday) of the week based on selected_date
$selected_timestamp = strtotime($selected_date);

// Adjust to Monday
$week_day_number = date('N', $selected_timestamp); // 1 (Mon) to 7 (Sun)
$monday_timestamp = strtotime("-" . ($week_day_number - 1) . " days", $selected_timestamp);
$sunday_timestamp = strtotime("+6 days", $monday_timestamp);

$start_date = date('Y-m-d 00:00:00', $monday_timestamp);
$end_date   = date('Y-m-d 23:59:59', $sunday_timestamp);


$where[] = 'match_date BETWEEN %s AND %s';
$params[] = $start_date;
$params[] = $end_date;

$sql = "SELECT * FROM $table_name";
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY match_date ASC';

$query = $wpdb->prepare($sql, ...$params);
$matches = $wpdb->get_results($query);

// Get filter options
$leagues = $wpdb->get_results("SELECT DISTINCT league_id, league_name FROM $table_name ORDER BY league_name ASC");

// Get distinct home_team and home_team_id only
$clubs = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT DISTINCT home_team_id, home_team 
         FROM `$table_name` 
         WHERE home_team_id IS NOT NULL 
         AND league_id = %d 
         ORDER BY home_team ASC",
        $selected_league_id
    )
);


?>

<section class="mtp-section">
    <div class="mtp-container">
        <form method="get" id="mtp-filter-form" class="mtp-filter-bar" style="margin-bottom: 20px;">
            <div class="mtp-date-group">
                <button class="mtp-nav-prev"><span>&lt;</span></button>
                <span class="mtp-date-range"><?php echo date('M j', strtotime($start_date)) . ' - ' . date('M j', strtotime($end_date)); ?></span>

                <!-- <span class="mtp-date-range"><?php echo date('M j', strtotime($start_date)) . ' - ' . date('M j', strtotime($end_date)); ?></span> -->
                <button class="mtp-nav-next"><span>&gt;</span></button>
            </div>

            <select name="league_id">
                <option value="all">Todas as Competições</option>
                <?php foreach ($leagues as $league): ?>
                    <option value="<?php echo esc_attr($league->league_id); ?>" <?php selected($selected_league_id, $league->league_id); ?>>
                        <?php echo esc_html($league->league_name); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="club_id">
                <option value="all">Todos os Clubes</option>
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
                                $match_status = $match->status;

                                if ($match_status === 'Match Finished'): ?>
                                    <div class="mtp-score"><?php echo is_numeric($match->home_goals) ? intval($match->home_goals) : '-'; ?></div>
                                    <div class="mtp-score"><?php echo is_numeric($match->away_goals) ? intval($match->away_goals) : '-'; ?></div>
                                <?php else: ?>
                                    <div class="mtp-score" colspan="2"><?php echo date('H:i', $match_timestamp); ?></div>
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
                <p style="padding: 20px; color: #a00;">Nenhuma partida encontrada</p>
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

            if (changed) {
                window.location.search = params.toString();
            }
        }

        function updateWeek(offsetDays) {
            const currentDate = new Date(getCurrentDateParam());
            currentDate.setDate(currentDate.getDate() + offsetDays);
            const newDate = currentDate.toISOString().slice(0, 10);

            const leagueId = leagueSelect.value || 'all';
            const clubId = clubSelect.value || 'all';
            updateURL(leagueId, clubId, newDate);
        }

        leagueSelect.addEventListener('change', () => {
            const leagueId = leagueSelect.value || 'all';
            const clubId = clubSelect.value || 'all';
            const date = getCurrentDateParam();
            updateURL(leagueId, clubId, date);
        });

        clubSelect.addEventListener('change', () => {
            const leagueId = leagueSelect.value || 'all';
            const clubId = clubSelect.value || 'all';
            const date = getCurrentDateParam();
            updateURL(leagueId, clubId, date);
        });

        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            updateWeek(-7);
        });

        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            updateWeek(7);
        });

        // Set default URL params on first load
        ensureDefaultParams();
    });
</script>

<?php get_footer(); ?>