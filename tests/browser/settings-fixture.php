<?php
/** Guarded CLI companion for SE-032 native admin browser tests. JSON stdin. */
if ('yes' !== getenv('SE_TEST_DISPOSABLE') || !getenv('SE_TEST_WP_ROOT')) exit(2);
$_SERVER['HTTPS'] = 'on';
require getenv('SE_TEST_WP_ROOT').'/wp-load.php';
if (!defined('SE0313_DISPOSABLE') || !is_file(ABSPATH.'SE0313-DISPOSABLE')) exit(3);
use ThePath\SprintEngine\Tutorial\Installer;
use ThePath\SprintEngine\Tutorial\Marker;
use ThePath\SprintEngine\Tutorial\Onboarding;
wp_set_current_user(1);
$input = json_decode(stream_get_contents(STDIN),true);
if ('admin-session' === ($input['action'] ?? '')) {
    $cookie = wp_generate_auth_cookie(1,time()+HOUR_IN_SECONDS,'logged_in');
    $token = wp_parse_auth_cookie($cookie,'logged_in')['token'];
    echo wp_json_encode(array(
        array('name'=>LOGGED_IN_COOKIE,'value'=>$cookie,'url'=>home_url('/'),'secure'=>true,'httpOnly'=>true),
        array('name'=>SECURE_AUTH_COOKIE,'value'=>wp_generate_auth_cookie(1,time()+HOUR_IN_SECONDS,'secure_auth',$token),'url'=>home_url('/'),'secure'=>true,'httpOnly'=>true)
    ));
    exit;
}
if ('tutorial-reset' === ($input['action'] ?? '')) {
    foreach (get_posts(array('post_type'=>'sprint_engine_sprint','post_status'=>array('publish','draft','trash'),'posts_per_page'=>-1)) as $post) {
        if (Marker::exists($post->ID)) wp_delete_post($post->ID,true);
    }
    // Disposable fixture only; this resets the independent first-install decision.
    delete_option('sprint_engine_tutorial_id');
    update_option(Onboarding::OPTION,'pending',false);
}
$id = Installer::find();
if ('tutorial-trash' === ($input['action'] ?? '') && is_int($id) && $id) wp_trash_post($id);
if ('tutorial-draft' === ($input['action'] ?? '') && is_int($id) && $id) wp_update_post(array('ID'=>$id,'post_status'=>'draft'));
$id = Installer::find();
global $wpdb;
$rows = array();
foreach (array('posts','postmeta','sprint_engine_enrolments','sprint_engine_step_progress') as $table) $rows[$table] = hash('sha256',wp_json_encode($wpdb->get_results("SELECT * FROM {$wpdb->prefix}{$table} ORDER BY 1",ARRAY_A)));
$options = array();
foreach (array('sprint_engine_participant_accounts','sprint_engine_runner_branding','sprint_engine_onboarding','sprint_engine_version','sprint_engine_schema_version','rewrite_rules') as $name) $options[$name] = get_option($name);
echo wp_json_encode(array('rows'=>$rows,'options'=>$options,'tutorial'=>is_wp_error($id)?'error':$id,'tutorial_status'=>is_int($id)&&$id?get_post_status($id):'', 'wp'=>$wp_version,'php'=>PHP_VERSION));
