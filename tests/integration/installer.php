<?php
/** SE-031.4.1 real schema proof, negative cases, retry and concurrent installers. */
use ThePath\SprintEngine\Database\Installer;
use ThePath\SprintEngine\Database\Migrations;
use ThePath\SprintEngine\Database\Schema;
if('yes'!==getenv('SE_TEST_DISPOSABLE')||!getenv('SE_TEST_WP_ROOT'))exit(2);
require getenv('SE_TEST_WP_ROOT').'/wp-load.php';
if(!defined('SE0313_DISPOSABLE')||!is_file(ABSPATH.'SE0313-DISPOSABLE'))exit(3);
require_once ABSPATH.'wp-admin/includes/upgrade.php';
global $wpdb;
// Children use the same owned tables, with a start barrier and real connections.
if('--worker'===($argv[1]??'')){
 $wpdb->prefix=$argv[2];if(!preg_match('/^[a-z0-9_]+_ix36_[a-f0-9]{12}_$/D',$wpdb->prefix))exit(4);
 file_put_contents($argv[3], 'ready');$until=microtime(true)+15;while(!is_file($argv[4])&&microtime(true)<$until)usleep(2000);
 wp_cache_flush(); // Parent fixtures change markers after child bootstrap/barrier.
 $ok=(new Installer())->install();echo json_encode(array('ok'=>$ok,'schema'=>get_option('sprint_engine_schema_version')));exit($ok?0:5);
}
set_error_handler(static function($s,$m,$f,$l){if(error_reporting()&$s)throw new ErrorException($m,0,$s,$f,$l);return false;});
$checks=0;$original_prefix=$wpdb->prefix;$wpdb->prefix.='ix36_'.bin2hex(random_bytes(6)).'_';$tables=array_keys(Migrations::version_two());$saved=array();foreach(array('sprint_engine_schema_version','sprint_engine_version','sprint_engine_installation_failed') as $key)$saved[$key]=get_option($key,false);
function installer_check($ok,$label){global $checks;if(!$ok)throw new RuntimeException($label);++$checks;echo "PASS: $label\n";}
function installer_markers(){update_option('sprint_engine_schema_version','1',false);update_option('sprint_engine_version','0.0.0',false);delete_option('sprint_engine_installation_failed');}
function installer_fixture(){global $wpdb,$tables;foreach($tables as $t)$wpdb->query("DROP TABLE IF EXISTS `$t`");installer_markers();if(!(new Installer())->install())throw new RuntimeException('Fixture installation failed');$now='2026-01-02 03:04:05';foreach($tables as $t)foreach(array(1,2) as $attempt){$row=array('user_id'=>1,'sprint_id'=>123,'attempt_number'=>$attempt,'status'=>'completed','completed_at'=>$now,'updated_at'=>$now);if(str_ends_with($t,'step_progress'))$row['step_id']=456;else{$row['created_at']=$now;$row['current_step_id']=null;}if(1!==$wpdb->insert($t,$row))throw new RuntimeException('Data fixture failed');}installer_markers();}
function installer_snapshot(){global $wpdb,$tables;$s=array();foreach($tables as $t){$s[$t]=$wpdb->get_results("SELECT * FROM `$t` ORDER BY id",ARRAY_A);foreach($s[$t] as &$row)ksort($row);unset($row);}return $s;}
function installer_denied($label,$before){global $wpdb;$result=(new Installer())->install();installer_check(false===$result&&'1'===get_option('sprint_engine_schema_version')&&'0.0.0'===get_option('sprint_engine_version')&&(bool)get_option('sprint_engine_installation_failed'),'Reject without advancing markers: '.$label);installer_check($before===installer_snapshot(),'Retain exact historical/current rows: '.$label);}
try{
 installer_fixture();$before=installer_snapshot();$ddl=0;$spy=static function($q)use(&$ddl){if(preg_match('/^(?:CREATE|ALTER|DROP) TABLE /i',$q))++$ddl;return $q;};add_filter('query',$spy);
 try{installer_check((new Installer())->install()&&(new Installer())->install(),'Repeated schema-2 installs verify both tables');}finally{remove_filter('query',$spy);}
 installer_check(0===$ddl&&$before===installer_snapshot(),'Repeat has zero cosmetic DDL and exact retained attempts/progress');
 foreach(Migrations::version_two() as $table=>$sql){$effective=Schema::compatible_sql($table,$sql);installer_check(is_string($effective)&&array()===dbDelta($effective,false)&&Schema::verify($table,$sql),'Effective plan empty and full live schema independently proved');}
 // Extra keys remain additive, including native non-BTREE index metadata.
 installer_check(false!==$wpdb->query("ALTER TABLE `{$tables[0]}` ADD FULLTEXT KEY extra_status_search (status)"),'Create native additional FULLTEXT index fixture');$extra_before=installer_snapshot();installer_check((new Installer())->install()&&$extra_before===installer_snapshot()&&'FULLTEXT'===$wpdb->get_row("SHOW INDEX FROM `{$tables[0]}` WHERE Key_name='extra_status_search'",ARRAY_A)['Index_type'],'Additional non-required key is retained without weakening required index proof');
 // Existing additive repair is retained for a missing column, without rewriting data.
 $enrol=$tables[0];$progress=$tables[1];$wpdb->query("ALTER TABLE `$enrol` DROP COLUMN last_activity_at");installer_markers();installer_check((new Installer())->install()&&Schema::verify($enrol,Migrations::version_two()[$enrol]),'Native additive repair restores missing nullable column');installer_check($before===installer_snapshot(),'Additive repair retains exact seeded records');
 $cases=array(
  'narrow integer'=>"ALTER TABLE `$enrol` MODIFY user_id int unsigned NOT NULL",
  'signed integer'=>"ALTER TABLE `$enrol` MODIFY user_id bigint NOT NULL",
  'tinyint boolean convention'=>"ALTER TABLE `$enrol` MODIFY user_id tinyint(1) unsigned NOT NULL",
  'zerofill convention'=>"ALTER TABLE `$enrol` MODIFY user_id bigint(20) unsigned ZEROFILL NOT NULL",
  'wrong varchar length'=>"ALTER TABLE `$enrol` MODIFY status varchar(21) NOT NULL DEFAULT 'not_started'",
  'wrong datetime type'=>"ALTER TABLE `$enrol` MODIFY completed_at timestamp NULL DEFAULT NULL",
  'wrong default'=>"ALTER TABLE `$enrol` ALTER attempt_number SET DEFAULT 2",
  'wrong nullability'=>"ALTER TABLE `$enrol` MODIFY attempt_number bigint unsigned NULL DEFAULT 1",
  'missing auto increment'=>"ALTER TABLE `$enrol` MODIFY id bigint unsigned NOT NULL",
  'wrong unique order'=>"ALTER TABLE `$enrol` DROP INDEX user_sprint_attempt, ADD UNIQUE KEY user_sprint_attempt (sprint_id,user_id,attempt_number)",
  'nonunique replacement'=>"ALTER TABLE `$enrol` DROP INDEX user_sprint_attempt, ADD KEY user_sprint_attempt (user_id,sprint_id,attempt_number)",
  'missing lookup'=>"ALTER TABLE `$enrol` DROP INDEX user_sprint_lookup",
  'nontransactional engine'=>"ALTER TABLE `$enrol` ENGINE=MyISAM",
 );
 foreach($cases as $label=>$alter){
  installer_fixture();if(false===$wpdb->query($alter))throw new RuntimeException('Negative fixture DDL failed');$before=installer_snapshot();
  // Suppress repair SQL, NOT the assertion: successful no-op makes last_error
  // insufficient, so the complete remaining plan/live attributes must refuse.
  $block=static fn($q)=>str_starts_with($q,'ALTER TABLE '.$enrol)||str_starts_with($q,'ALTER TABLE `'.$enrol.'`')?'SELECT 1':$q;add_filter('query',$block);
  try{installer_denied($label,$before);}finally{remove_filter('query',$block);}
 }
 foreach(array('SHOW FULL COLUMNS','SHOW INDEX','SHOW TABLE STATUS','SHOW TABLES') as $kind){
  installer_fixture();$before=installer_snapshot();$empty=static fn($q)=>str_starts_with($q,$kind)?'SELECT 1 WHERE 0':$q;add_filter('query',$empty);try{installer_denied('empty '.$kind,$before);}finally{remove_filter('query',$empty);}
  installer_fixture();$before=installer_snapshot();$fail=static fn($q)=>str_starts_with($q,$kind)?'SELECT * FROM ix36_nonexistent_metadata_table':$q;add_filter('query',$fail);try{installer_denied('failed '.$kind,$before);}finally{remove_filter('query',$fail);}
 }
 installer_fixture();$before=installer_snapshot();$skip=static fn()=>array();$wpdb->query("ALTER TABLE `$enrol` DROP COLUMN last_activity_at");$before=installer_snapshot();add_filter('dbdelta_queries',$skip);try{installer_denied('incomplete/empty native plan',$before);}finally{remove_filter('dbdelta_queries',$skip);}
 installer_check((new Installer())->install()&&!get_option('sprint_engine_installation_failed')&&'2'===get_option('sprint_engine_schema_version'),'Retry after refused proof completes and clears failure flag');
 installer_fixture();update_option('sprint_engine_schema_version','2',false);update_option('sprint_engine_version',SPRINT_ENGINE_VERSION,false);$wpdb->query("ALTER TABLE `$enrol` MODIFY attempt_number bigint unsigned NULL DEFAULT 1");$before=installer_snapshot();
 installer_check(!(new Installer())->install()&&'2'===get_option('sprint_engine_schema_version')&&SPRINT_ENGINE_VERSION===get_option('sprint_engine_version')&&(bool)get_option('sprint_engine_installation_failed'),'Failed revalidation preserves prior schema-2 markers but records failure to block service use');installer_check($before===installer_snapshot(),'Existing schema-2 failure retains exact prior attempt/progress data');
 installer_fixture();$sql=Migrations::version_two()[$enrol];$sql=str_replace('KEY sprint_id (sprint_id)','KEY sprint_id (sprint_id),'."\n".'KEY status_lookup (status)',$sql);$wpdb->query("ALTER TABLE `$enrol` ADD KEY status_lookup (status(3))");installer_check(!Schema::verify($enrol,$sql),'Native partial-prefix index cannot satisfy full-column expected key');
 installer_fixture();$sql=Migrations::version_two()[$enrol];installer_check(!Schema::verify($enrol,str_replace('user_id bigint(20) unsigned','user_id tinyint(1) unsigned',$sql)),'Unknown/meaningful declaration cannot silently evade the verifier');
 installer_fixture();$before=installer_snapshot();$children=array();$go=tempnam(sys_get_temp_dir(),'ix36go');unlink($go);
 try{
  for($i=0;$i<2;$i++){$ready=tempnam(sys_get_temp_dir(),'ix36ready');unlink($ready);$p=proc_open(array(PHP_BINARY,'-c',php_ini_loaded_file(),__FILE__,'--worker',$wpdb->prefix,$ready,$go),array(0=>array('pipe','r'),1=>array('pipe','w'),2=>array('pipe','w')),$pipes,null,null,array('bypass_shell'=>true));if(!is_resource($p))throw new RuntimeException('Concurrent worker failed');fclose($pipes[0]);$children[]=array($p,$pipes,$ready);}
  $until=microtime(true)+15;while((!is_file($children[0][2])||!is_file($children[1][2]))&&microtime(true)<$until)usleep(5000);if(!is_file($children[0][2])||!is_file($children[1][2]))throw new RuntimeException('Concurrent start barrier failed');file_put_contents($go,'start');
  foreach($children as [$p,$pipes,$ready]){$out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($p);installer_check(0===$exit&&''===$err&&(json_decode($out,true)['ok']??false),'Independent concurrent healthy installer succeeds with complete proof');unlink($ready);}
 }finally{if(is_file($go))unlink($go);}
 installer_check($before===installer_snapshot(),'Concurrent installers retain exact historical/current records');
}finally{foreach($tables as $t)$wpdb->query("DROP TABLE IF EXISTS `$t`");$wpdb->prefix=$original_prefix;foreach($saved as $k=>$v){if(false===$v)delete_option($k);else update_option($k,$v,false);}}
echo "INSTALLER COMPLETE: $checks assertions; WP $wp_version / PHP ".PHP_VERSION.' / '.$wpdb->dbh->server_info."\n";
