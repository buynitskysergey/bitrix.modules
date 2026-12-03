<?php
return [
	'controllers' => [
		'value' => [
			'defaultNamespace' => '\\Bitrix\\Vote\\Controller',
			'restIntegration' => [
				'enabled' => true,
			]
		],
		'readonly' => true,
	],
	'messenger' => [
		'value' => [
			'queues' => [
				'vote_poll_autoclose' => [
					'handler' => \Bitrix\Vote\Integration\Im\Autoclose\PollAutocloseReceiver::class,
					'retry_strategy' => [
						'max_retries' => 3,
						'delay' => 60,
						'multiplier' => 2,
					],
				],
			],
		],
		'readonly' => true,
	],
];