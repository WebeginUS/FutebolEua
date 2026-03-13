<?php
require_once(dirname(__FILE__) . '/wp-load.php');

$RAPID_API_KEY = '';

$script_actions  = [
    "fixtures",
    "teams-statistics",
    "player-topscorers",
    "player-statistics",
    "player-profile",
    "player-squads",
    "standings",
    "leagues"
];

$action = '';
if ($argc > 1) {
	$firstArg = $argv[1];
	list($key, $value) = explode('=', $firstArg, 2);
	if ($key == 'action') {
		$action = $value;
	} else {
		echo "Invalid Request.";
		exit;
	}
} else {
	echo "Invalid Request.";
	exit;
}

echo "Executing action: $action";