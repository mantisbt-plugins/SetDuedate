<?PHP
# what is the table
$table	= gpc_get_string( 'table' );
# Adding definition
$category	= $_REQUEST['sel_cat'];
$days 		= $_REQUEST['due_days'];
$query = "INSERT INTO $table ( id,duedays ) VALUES (  '$category','$days')";
if(!db_query_bound($query)){ 
	trigger_error( ERROR_DB_QUERY_FAILED, ERROR );
}
$link="/plugin.php?page=SetDuedate/cat_definition";
print_header_redirect( $link);