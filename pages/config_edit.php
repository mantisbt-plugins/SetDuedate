<?php
// authenticate
auth_reauthenticate();
access_ensure_global_level( config_get( 'manage_plugin_threshold' ) );
// Read results
$f_duedate_days = gpc_get_int( 'duedate_days', 7 );
// update results
plugin_config_set( 'duedate_days', $f_duedate_days );
// redirect
print_successful_redirect( plugin_page( 'config',TRUE ) );