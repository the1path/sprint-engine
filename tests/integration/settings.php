<?php
/** SE-032 native navigation, rendering and asset isolation. Disposable site only. */
use ThePath\SprintEngine\Settings\SettingsPage;
use ThePath\SprintEngine\Settings\ParticipantAccountsAdmin;
use ThePath\SprintEngine\Settings\ParticipantAccounts;
use ThePath\SprintEngine\Settings\RunnerBranding;

$root = getenv('SE_TEST_WP_ROOT');
if (!$root || 'yes' !== getenv('SE_TEST_DISPOSABLE')) exit(1);
$_SERVER['HTTPS'] = 'on';
require $root . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
error_reporting(E_ALL);
set_error_handler(static function($severity,$message,$file,$line){throw new ErrorException($message,0,$severity,$file,$line);});
$count = 0;
function settings_check($ok,$label){global $count;if(!$ok)throw new RuntimeException($label);$count++;echo "PASS: $label\n";}
wp_set_current_user(1);
$page = new SettingsPage(); $page->menu();
$hook = get_plugin_page_hookname('sprint-engine-settings','edit.php?post_type=sprint_engine_sprint');
$participants = new ParticipantAccountsAdmin();
$before = array();
foreach (array(ParticipantAccounts::OPTION,RunnerBranding::OPTION,'sprint_engine_onboarding','sprint_engine_version','sprint_engine_schema_version','rewrite_rules') as $name) $before[$name] = get_option($name);
foreach (array('posts','postmeta','sprint_engine_enrolments','sprint_engine_step_progress') as $table) $before[$table] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}{$table} ORDER BY 1", ARRAY_A);
foreach (array(null,'','GENERAL','Branding','https://outside.invalid','<script>bad</script>',array('branding'),1,true) as $bad) {
    $_GET['tab'] = $bad;
    settings_check('general' === SettingsPage::active_tab(), 'Noncanonical tab safely selects General: '.gettype($bad));
}
unset($_GET['tab']);
settings_check('general' === SettingsPage::active_tab(), 'Base Settings URL keeps General default');
settings_check(SettingsPage::url(array('branding')) === SettingsPage::url('general'), 'URL helper rejects noncanonical destinations');
foreach (array('general','participant-accounts','branding') as $tab) {
    $_GET['tab'] = $tab;
    $GLOBALS['wp_styles'] = new WP_Styles(); $GLOBALS['wp_scripts'] = new WP_Scripts();
    $page->enqueue($hook); $participants->enqueue($hook);
    settings_check(wp_script_is('sprint-engine-runner-settings','enqueued') === ('branding' === $tab) && wp_script_is('media-views','enqueued') === ('branding' === $tab) && wp_style_is('sprint-engine-runner-settings','enqueued') === ('branding' === $tab), "$tab isolates branding/media assets");
    settings_check(wp_script_is('sprint-engine-participant-settings','enqueued') === ('participant-accounts' === $tab), "$tab isolates participant enhancement");
    ob_start(); $page->render(); $html = ob_get_clean();
    settings_check(substr_count($html,'aria-current="page"') === 1 && substr_count($html,'class="nav-tab') === 4 && str_contains($html,esc_url(SettingsPage::url($tab))), "$tab has three real native links and one current-page indicator");
    settings_check(str_contains($html,'id="se-branding-form"') === ('branding' === $tab) && str_contains($html,'id="sprint-engine-participants-form"') === ('participant-accounts' === $tab) && str_contains($html,'sprint-engine-tutorial-title') === ('general' === $tab), "$tab renders only its own controls");
    settings_check(!str_contains($html,'<script>bad</script>'), "$tab never reflects raw navigation input");
}
$GLOBALS['wp_styles'] = new WP_Styles(); $GLOBALS['wp_scripts'] = new WP_Scripts();
$page->enqueue('dashboard'); $participants->enqueue('dashboard');
settings_check(!wp_style_is('sprint-engine-settings','enqueued') && !wp_script_is('sprint-engine-participant-settings','enqueued'), 'Unrelated screens omit all settings assets');
set_current_screen('sprint_engine_sprint');get_current_screen()->is_block_editor(true);
$pending = static fn() => ParticipantAccounts::defaults();
add_filter('pre_option_'.ParticipantAccounts::OPTION,$pending);
$participants->enqueue_notice();
settings_check(wp_script_is('sprint-engine-participant-notice','enqueued'), 'Sprint Gutenberg editor receives native setup notice');
wp_scripts()->queue=array();set_current_screen('page');get_current_screen()->is_block_editor(true);$participants->enqueue_notice();
settings_check(!wp_script_is('sprint-engine-participant-notice','enqueued'), 'Unrelated Gutenberg editor omits setup notice assets');
set_current_screen('sprint_engine_step');get_current_screen()->is_block_editor(true);wp_set_current_user(0);$participants->enqueue_notice();
settings_check(!wp_script_is('sprint-engine-participant-notice','enqueued'), 'Member capability gate also protects editor notice assets');
wp_set_current_user(1);remove_filter('pre_option_'.ParticipantAccounts::OPTION,$pending);
$quiet = static fn() => array_merge(ParticipantAccounts::defaults(),array('mode'=>'invitation'));
add_filter('pre_option_'.ParticipantAccounts::OPTION,$quiet);$participants->enqueue_notice();
settings_check(!wp_script_is('sprint-engine-participant-notice','enqueued'), 'Configured invitation mode adds no unrelated editor warning');
remove_filter('pre_option_'.ParticipantAccounts::OPTION,$quiet);
foreach ($before as $name => $value) {
    $actual = in_array($name,array('posts','postmeta','sprint_engine_enrolments','sprint_engine_step_progress'),true) ? $wpdb->get_results("SELECT * FROM {$wpdb->prefix}{$name} ORDER BY 1", ARRAY_A) : get_option($name);
    settings_check($value === $actual, "Tab navigation preserves $name");
}
unset($_GET['tab']);
echo "Completed $count settings checks.\n";
