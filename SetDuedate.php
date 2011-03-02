<?php

class SetDuedatePlugin extends MantisPlugin {

	function register() {
		$this->name = 'SetDuedate';    
		$this->description = 'Ability to set duedate upon registering';    
		$this->page = 'config';           
		$this->version = '2.0';     
		$this->requires = array( 'MantisCore' => '1.2.0', );
		$this->author = 'Cas Nuy / Istvan Baktai';        
		$this->contact = '';       
		$this->url = '';           
	}

	function config() {
		return array(
			'duedate_days_default'	=> 14,
			'duedate_days_priority_10' => 28,		//default due date for priority NONE
			'duedate_days_priority_20' => 21,		//default due date for priority LOW
			'duedate_days_priority_30' => 14,		//default due date for priority NORMAL
			'duedate_days_priority_40' => 7,		//default due date for priority HIGH
			'duedate_days_priority_50' => 3,		//default due date for priority URGENT
			'duedate_days_priority_60' => 1,		//default due date for priority IMMEDIATE
			);
	}


	function init() { 
		plugin_event_hook( 'EVENT_REPORT_BUG_DATA', 'setDate' );
	}


	function setDate($p_event,$p_bug_data) {
		if ($p_bug_data->due_date == date_get_null() or $p_bug_data->due_date < time())
			{
			$priorities = array(10, 20, 30, 40, 50,60);
			if (in_array($p_bug_data->priority, $priorities)) {
				$p_bug_data->due_date = time()+ plugin_config_get('duedate_days_priority_' . $p_bug_data->priority)* 24 * 60 * 60;
			} else {
				$p_bug_data->due_date = time()+ plugin_config_get('duedate_days_default')* 24 * 60 * 60;
			}

		}
		return $p_bug_data;
	}
}