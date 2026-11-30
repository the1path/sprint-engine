<?php
/** Actual native CREATE/ALTER denials on explicitly disposable databases only. */
use ThePath\SprintEngine\Database\Installer;
use ThePath\SprintEngine\Database\Migrations;
if('yes'!==getenv('SE_TEST_DISPOSABLE')||'yes'!==getenv('SE_TEST_DB_ADMIN')||!getenv('SE_TEST_WP_ROOT'))exit(2);
require getenv('SE_TEST_WP_ROOT').'/wp-load.php';if(!defined('SE0313_DISPOSABLE')||!is_file(ABSPATH.'SE0313-DISPOSABLE'))exit(3);
require_once ABSPATH.'wp-admin/includes/upgrade.php';global $wpdb;$original=$wpdb;$prefix=$original->prefix.'grant_'.bin2hex(random_bytes(4)).'_';$account='ix36_'.bin2hex(random_bytes(6));$pw=bin2hex(random_bytes(24));$limited=null;$created=false;$tables=array();$checks=0;$saved=array();foreach(array('sprint_engine_schema_version','sprint_engine_version','sprint_engine_installation_failed') as $key)$saved[$key]=get_option($key,false);
function permissions_check($ok,$label){global $checks;if(!$ok)throw new RuntimeException($label);++$checks;echo "PASS: $label\n";}
if(!preg_match('/^[a-zA-Z0-9_]+$/D',DB_NAME)||!preg_match('/^[a-zA-Z0-9_]+$/D',$original->options))exit(4);
try{
 $created=false!==$original->query($original->prepare('CREATE USER %s@%s IDENTIFIED BY %s',$account,'127.0.0.1',$pw));if(!$created)throw new RuntimeException('Disposable administrator grants required');
 $original->query($original->prepare('GRANT SELECT ON `'.DB_NAME.'`.* TO %s@%s',$account,'127.0.0.1'));$original->query($original->prepare('GRANT INSERT,UPDATE,DELETE ON `'.DB_NAME.'`.`'.$original->options.'` TO %s@%s',$account,'127.0.0.1'));
 $limited=new wpdb($account,$pw,DB_NAME,DB_HOST);$limited->set_prefix($original->prefix);$limited->prefix=$prefix;$wpdb=$limited;$tables=array_keys(Migrations::version_two());
 update_option('sprint_engine_schema_version','1',false);update_option('sprint_engine_version','0.0.0',false);delete_option('sprint_engine_installation_failed');
 permissions_check(!(new Installer())->install(),'Actual missing CREATE grant refuses fresh installation');permissions_check('1'===get_option('sprint_engine_schema_version')&&'0.0.0'===get_option('sprint_engine_version')&&(bool)get_option('sprint_engine_installation_failed'),'CREATE denial retains old markers and records safe failure');
 $wpdb=$original;$saved_prefix=$original->prefix;$original->prefix=$prefix;foreach(Migrations::version_one() as $sql)dbDelta($sql);$original->prefix=$saved_prefix;
 $wpdb=$limited;wp_cache_flush();permissions_check(!(new Installer())->install(),'Actual missing ALTER grant refuses schema-1 migration');permissions_check('1'===get_option('sprint_engine_schema_version')&&'0.0.0'===get_option('sprint_engine_version'),'ALTER denial never advances schema/plugin marker');
 $wpdb=$original;foreach($tables as $t)permissions_check(null===$original->get_var("SHOW COLUMNS FROM `$t` LIKE 'attempt_number'"),'Denied migration leaves legacy schema intact');
}finally{$wpdb=$original;if($limited)$limited->close();foreach($tables as $t)$original->query("DROP TABLE IF EXISTS `$t`");if($created)$original->query($original->prepare('DROP USER %s@%s',$account,'127.0.0.1'));wp_cache_flush();foreach($saved as $k=>$v){if(false===$v)delete_option($k);else update_option($k,$v,false);}}
echo "INSTALLER PERMISSIONS COMPLETE: $checks assertions.\n";
