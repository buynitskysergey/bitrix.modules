<?php

use Bitrix\Tasks\Integration\BizProc\NodeFilter\CrmTaskSourceProvider;

return [
	'value' => [
		'sources' => [
			'TASK' => [
				'provider' => CrmTaskSourceProvider::class,
				'contexts' => [
					['crm', 'DEAL'],
				],
			],
		],
	],
	'readonly' => true,
];
