<?php
/** Native simultaneous fresh creation: complete proof or recoverable refusal. */
use ThePath\SprintEngine\Database\Installer;
use ThePath\SprintEngine\Database\Migrations;
use ThePath\SprintEngine\Database\Schema;
if('yes'!==getenv('SE_TEST_DISPOSABLE')||!getenv('SE_TEST_WP_ROOT'))exit(2);require getenv('SE_TEST_WP_ROOT').'/wp-load.php';if(!defined('SE0313_DISPOSABLE')||!is_file(ABSPATH.'SE0313-DISPOSABLE'))exit(3);
global $wpdb;$old=$wpdb->prefix;$wpdb->prefix.='ix36_'.bin2hex(random_bytes(6)).'_';$tables=Migrations::version_two();$children=array();$saved=array();foreach(array('sprint_engine_schema_version','sprint_engine_version','sprint_engine_installation_failed') as $k)$saved[$k]=get_option($k,false);$go=tempnam(sys_get_temp_dir(),'ix36go');unlink($go);$checks=0;
function concurrent_check($ok,$label){global $checks;if(!$ok)throw new RuntimeException($label);++$checks;echo "PASS: $label\n";}
try{
 for($i=0;$i<2;$i++){$ready=tempnam(sys_get_temp_dir(),'ix36ready');unlink($ready);$p=proc_open(array(PHP_BINARY,'-c',php_ini_loaded_file(),__DIR__.'/installer.php','--worker',$wpdb->prefix,$ready,$go),array(0=>array('pipe','r'),1=>array('pipe','w'),2=>array('pipe','w')),$pipes,null,null,array('bypass_shell'=>true));if(!is_resource($p))throw new RuntimeException('Worker unavailable');fclose($pipes[0]);$children[]=array($p,$pipes,$ready);}
 $until=microtime(true)+15;while((!is_file($children[0][2])||!is_file($children[1][2]))&&microtime(true)<$until)usleep(5000);if(!is_file($children[0][2])||!is_file($children[1][2]))throw new RuntimeException('Barrier failed');
 update_option('sprint_engine_schema_version','1',false);update_option('sprint_engine_version','0.0.0',false);delete_option('sprint_engine_installation_failed');file_put_contents($go,'go');$success=0;
 foreach($children as [$p,$pipes,$ready]){$out=stream_get_contents($pipes[1]);$error=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($p);$r=json_decode($out,true);concurrent_check(in_array($exit,array(0,5),true)&&is_array($r)&&($exit===0)===$r['ok']&&!str_contains($error,'Fatal error'),'Fresh concurrent worker reports verified success or explicit recoverable refusal');$success+=(int)$r['ok'];unlink($ready);}
 wp_cache_flush();
 if('2'===get_option('sprint_engine_schema_version'))foreach($tables as $table=>$sql)concurrent_check(Schema::verify($table,$sql),'Concurrent published schema marker has complete native schema proof');else concurrent_check((bool)get_option('sprint_engine_installation_failed'),'Unfinished concurrent creation retains failure state');
 concurrent_check((new Installer())->install()&&!get_option('sprint_engine_installation_failed')&&'2'===get_option('sprint_engine_schema_version'),'Idempotent retry after simultaneous fresh creators finishes safely');
 foreach($tables as $table=>$sql)concurrent_check(Schema::verify($table,$sql)&&0===(int)$wpdb->get_var("SELECT COUNT(*) FROM `$table`"),'Fresh concurrent install/retry leaves exact empty owned tables and valid schema');
}finally{foreach($tables as $table=>$sql)$wpdb->query("DROP TABLE IF EXISTS `$table`");$wpdb->prefix=$old;if(is_file($go))unlink($go);foreach($saved as $k=>$v){if(false===$v)delete_option($k);else update_option($k,$v,false);}}
echo "INSTALLER CONCURRENCY COMPLETE: $checks assertions.\n";
