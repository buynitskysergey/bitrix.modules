<?php
$landing_default_option = array(
	'site_template_id' => 'landing24',
	'deleted_lifetime_days' => '30',
	'history_lifetime_days' => '30',
	'rights_extended_mode' => 'N',
	'public_hook_on_save' => 'Y',
	// minutes the retouch editor waits for the answer of the agent to one turn
	'markup_editor_ai_turn_timeout' => '65',
	'portal_url' => $_SERVER['HTTP_HOST'] ?? null
);
