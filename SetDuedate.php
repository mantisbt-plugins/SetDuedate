<?php

class SetDuedatePlugin extends MantisPlugin {

	function register() {
		$this->name = 'SetDuedate';    
		$this->description = 'Ability to set duedate upon registering';    
		$this->page = 'config';           
		$this->version = '1.0';     
		$this->requires = array( 'MantisCore' => '1.2.0', );
		$this->author = 'Cas Nuya';        
		$this->contact = '';       
		$this->url = '';           
	}

	function config() {
		return array(
			'duedate_days'	=> 7,
			);
	}


	function init() { 
		plugin_event_hook( 'EVENT_REPORT_BUG_DATA', 'setDate' );
	}


	function setDate($p_event,$p_bug_data) {
		if ($p_bug_data->due_date == date_get_null()){
			$p_bug_data->due_date = time()+ (plugin_config_get('duedate_days')* 24 * 60 * 60);
		}
		return $p_bug_data;
	}
}