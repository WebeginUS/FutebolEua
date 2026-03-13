<?php
	
if( !defined( 'ABSPATH' ) )
	exit;
	
	
class FA_SportOdds_View {
	
	public static function RegistrationPage() {
	    echo '<div class="wrap"><div id="icon-tools" class="icon32"></div>';
	        echo '<h2>Sport Odds: Account</h2>';
	        
	    $user_data = wp_get_current_user();
	    $d = explode('.', $_SERVER['SERVER_NAME']);
	    
	    global $current_user;
	    get_currentuserinfo();
	    
	    $username = $d[count($d)-2];
		$name = $current_user->display_name;
		$email = $current_user->user_email;
		
?>
		<style>.fa-sport-odds label { width: 150px; display: inline-block; }.fa-sport-odds input[type="text"] { width: 300px; }</style>
		
		<?php if (! isset($_GET['existing_account']) ) : ?>
		<h3>Step 1: Register your website</h3>
		
		<h2>READ FIRST</h2>
		<p><strong>Why do I need to do this?</strong><br>In order to <u>track your revenue</u> we need to setup an account for your website.</p>
		<p><strong>Where can I find out more info about your affiliate program?</strong><br>Visit our website <a href="http://www.finalaffiliates.com" target="_blank">finalaffiliates.com</a>.</p>

		<p><strong>Which gambling site will I promote?</strong><br><a href="https://www.betfinal.com" target="_blank">Betfinal.com</a> is our gambling website, with awards such as "Innovation in In-Play Betting" in the EGR Awards for the last three years (2014, 2015 and 2016) and Best Sports Betting Supplier of the Year 2016. All new registered player have the option to opt-in for welcome bonuses to make your marketing more attractive, these bonuses changes pending on visitors geographic location.</p>

		<p><strong>How is my earnings calculated and how is it paid to me?</strong><br>You will get up to 45% commission on your referred players game loss, minus 20% administration fees. The money you generate can either be paid to one of your eWallets (Skrill, Paysafecard or Neteller) or via bank transfer. Once you registered your account you will be able to setup your preferred method.</p>
		
		<p><strong>Can I get a better deal?</strong><br>All active accounts are up for review after 3 months or by request.</p>
		
		<p><strong>What if I already have an account?</strong><br>Press the button "Register with existing account" down below.</p>
		
		<p><strong>Do you accept all players around the world?</strong><br>Unfortunately not, at the moment we do not accept players from following countries: Bulgaria, Denmark, France, Spain, Israel, Italy, UK and United States. If this is your target audience this might not be the right channel for you.</p>

		<form class="fa-sport-odds" method="post" onsubmit="return FA_SportOdds_VerifyNewUser();">
			<?php wp_nonce_field( 'fa-sport-odds-reg', 'fa-sport-odds-reg-nonce-field' ); ?>		
			<h4>Registration form:</h4>
			<h5>Please fill in required fields below</h5>
			<p><label>Username:</label>
				<input type="text" name="fa_sport_odds-USERNAME" value="<?php echo $username; ?>">
			</p>
			<p><label>Name:</label>
				<input type="text" name="fa_sport_odds-NAME" value="<?php echo $name; ?>">
			</p>
			<p><label>Email:</label>
				<input type="text" name="fa_sport_odds-EMAIL" value="<?php echo $email; ?>">
			</p>
			<h4>Secret Question: What is your favourite team?</h4>
			<p><input type="text" name="fa_sport_odds-SECRETPASSWORD" value="" placeholder="Fill in your secret answer here"><br>
				<em>To verify your identify later if needed.</em>
			</p>
			<p><label style="width:100%;"><input type="checkbox" value="1" name="verify"> I hereby acknowledge that I am above 18 years old and have read and accepted your terms and conditions. See the <a href="https://affiliates.betfinal.com/terms_and_conditions.asp" target="_blank">terms here</a>.</label></p>
			<p class="submit"><input type="submit" name="submit" id="submit" class="button button-primary" value="Register new account"> <input type="button" value="Register with existing account" class="button" onclick="location.href='<?php echo admin_url('options-general.php?page=fa-odds-account-page'); ?>&existing_account=1';"></p>
		</form>
		<p>When we've received your application, we will approve it as soon as we can (usually within few hours) and email you login details to our report system finalaffiliates.com. Once your account is approved you will be able to start generating revenue by adding our widget to your site. Select the top two most desired leagues for your traffic and odds will be presented with your tracking code automatically.</p> 
		
		<?php else: ?>
		
		<?php if (isset($_POST['fa_sport_odds-EMAILEXISTING'])): ?>
			<h1 style="border: 3px solid red;padding:1em;margin:1em 0;">No existing user found!</h1>
		<?php endif; ?>
		
		<h3>Step 1: Register your website</h3>
		<p>1. Make sure you already have an account with <a href="http://www.finalaffiliates.com" target="_blank">finalaffiliates.com</a>.<br>
		2. It is OK to use same account on multiple websites.<br>
		3. You need to register your website in order to get correct tracking links.</p>
			
		<form class="fa-sport-odds" method="post" onsubmit="return FA_SportOdds_VerifyExistingUser();">
			<h4>Registration form:</h4>
			<h5>Please fill in required fields below</h5>
			<p><label>Email:</label>
				<input type="text" name="fa_sport_odds-EMAILEXISTING" value="<?php echo $user_data->user_email; ?>">
			</p>
			<p><label>Secret answer:</label>
				<input type="text" name="fa_sport_odds-SECRETANSWER" value=""><br>
				<em><small>(Fill in your secret answer to the question: What is your favourite team?)</small></em>
			</p>
			<p><label style="width:100%;"><input type="checkbox" value="1" name="verify"> I hereby acknowledge that I am above 18 years old and have read and accepted your terms and conditions. See the <a href="https://affiliates.betfinal.com/terms_and_conditions.asp" target="_blank">terms here</a>.</label></p>
			<p class="submit"><input type="submit" name="submit" id="submit" class="button button-primary" value="Register with existing account"> <input type="button" value="Register new account" class="button" onclick="location.href='<?php echo admin_url('options-general.php?page=fa-odds-account-page'); ?>';"></p>
		</form>
		<p>When we've received your application, we will approve it as soon as we can (usually within few hours) and email you login details to our report system finalaffiliates.com. Once your account is approved you will be able to start generating revenue by adding our widget to your site. Select the top two most desired leagues for your traffic and odds will be presented with your tracking code automatically.</p> 
			
		</form>		
		
		<?php endif; ?>
<?php	        
	        
	    echo '</div>';
	}
	
	public static function PendingPage() {
	    echo '';
	        echo '';
?>	 
	 <div class="wrap"><div id="icon-tools" class="icon32"></div>
		<h2>Sport Odds: Account Pending</h2>
		<p>Your account is still pending, please wait for an account manager to approve your application. Once your application is approved you will be notified.</p>
		<p>If you think that your application has been pending for to long, please contact our support at <a href="mailto:info@finalaffiliates.com">info@finalaffiliates.com</a>. An application is usually approved within 24 hours.</p>
		<p>Thank you for using our services.<br><br>Best regards,<br>Finalaffiliates Team<br><a href="http://www.finalaffiliates.com" target="_blank">finalaffiliates.com</a></p>
	</div>
<?php       
	}
	
	public static function AccountPage() {
		$obj = FA_SportOdds::get_instance();
		$trans = get_option('fa-sport-odds-translation');
?>
<style>.fa-sport-odds-not-registered-notice {display: none !important;}</style>
<script>
function IA_Login(){
	window.open('', 'ia_system');
	document.getElementById('IA_Login').submit();
}
</script>
<div class="wrap"><div id="icon-tools" class="icon32"></div>
	<h2>Sport Odds: My Account</h2>

	<h3>Check your revenue</h3>
	<form method="post" id="IA_Login" action="https://affiliates.betfinal.com/login.asp" target="ia_system">
		<input type="hidden" name="username" value="<?php echo $obj->options['ia_username']; ?>">
		<input type="hidden" name="password" value="<?php echo $obj->options['ia_password']; ?>">
	</form>
	<p>
		<a class="button" onclick="IA_Login()">Login to Finalaffiliates</a>
	</p>

	<h3>Support/help</h3>
	<p>If you have any questions or need help don't hesitate to contact us on <a href="mailto:info@finalaffiliates.com">info@finalaffiliates.com</a>.</p>

	
	<h3>FA Sport Odds Widget</h3>
	<p>Make sure you have added your widget in one of your sidebars, go to <a href="<?php echo admin_url('widgets.php'); ?>">widgets</a> and drag "FA Sport Odds" and configure after your liking.</p>
	
	<h3>Team and league translations</h3>
	<p>If you need to translate a team and league to your local language, fill in the original name and your translated string below.</p>
	
	<form method="post">
		<?php wp_nonce_field( 'fa-sport-odds-translation', 'fa-sport-odds-translation-nonce-field' ); ?>
		<div style="display:inline-block;"><label>Original name<br></label>
		<input type="text" name="value"></div>
		<div style="display:inline-block;margin-left: 1em;"><label>New name<br></label>
		<input type="text" name="new_value"></div>
		<?php submit_button("Add translations"); ?>
	</form>
	
	<?php if (!empty($trans)): ?>
	<style>
		.fa-sport-odds-transtable {
			 width: 100%;
			 max-width: 500px;
		}
		.fa-sport-odds-transtable th {
			text-align: left;
			border-bottom: 1px solid #333333;
			margin: 0;
		}
	</style>
	<table class="fa-sport-odds-transtable">
		<tr>
			<th>Original name</th>
			<th>Translated name</th>
			<th>&nbsp;</th>
		</tr>
		<?php foreach (array_reverse($trans, true) as $value=>$new_value): ?>
		<tr>
			<td><?php echo $value; ?></td>
			<td><?php echo $new_value; ?></td>
			<td><a href="?page=fa-odds-account-page&translations=delete&authkey=<?php echo $obj->options['authkey'];?>&value=<?php echo $value; ?>" class="button">Delete</a></td>
		</tr>
		<?php endforeach; ?>
	</table>
	<?php endif; ?>
</div>

<?php	
	}
}