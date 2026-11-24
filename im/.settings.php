<?php

return [
	'feature-flags' => [
		'value' => [
			'defaultNamespace' => '\\Bitrix\\Im\\Public\\Features',
		],
		'readonly' => true,
	],
	'controllers' => [
		'value' => [
			'namespaces' => [
				'\\Bitrix\\Im\\V2\\Controller' => 'v2',
			],
			'defaultNamespace' => '\\Bitrix\\Im\\Controller',
			'restIntegration' => [
				'enabled' => true,
				'scopes' => ['im.import']
			]
		],
		'readonly' => true,
	],
	'services' => [
		'value' => [
			'Im.Messenger' => [
				'className' => \Bitrix\Im\V2\Service\Messenger::class,
			],
			'Im.PullSender' => [
				'className' => \Bitrix\Im\V2\Pull\Sender::class,
			],
			'Im.Services.Message' => [
				'className' => \Bitrix\Im\Services\Message::class,
			],
			'Im.Services.MessageParam' => [
				'className' => \Bitrix\Im\Services\MessageParam::class,
			],
			'Im.Services.Promotion' => [
				'className' => \Bitrix\Im\V2\Promotion\Promotion::class,
			],
			'Im.AccessService' => [
				'className' => \Bitrix\Im\V2\Service\AccessService::class,
			],
			\Bitrix\Im\V2\Public\Provider\Copilot\AnswerProvider::class => [
				'className' => \Bitrix\Im\V2\Public\Provider\Copilot\AnswerProvider::class,
				'constructorParams' => static function (): array {
					return [\Bitrix\Im\V2\Integration\AI\AIHelper::getExistingCopilotBotId()];
				},
			],
			'Im.GuestInviteSmsTransport' => [
				'className' => \Bitrix\Im\V2\SharingLink\Transport\DefaultGuestInviteSmsTransport::class,
			],
			'Im.GuestInviteEmailTransport' => [
				'className' => \Bitrix\Im\V2\SharingLink\Transport\DefaultGuestInviteEmailTransport::class,
			],
		],
		'readonly' => true,
	],
	'ui.entity-selector' => [
		'value' => [
			'filters' => [
				[
					'id' => 'im.userDataFilter',
					'entityId' => 'user',
					'className' => \Bitrix\Im\Integration\UI\EntitySelector\UserDataFilter::class,
				],
				[
					'id' => 'im.departmentDataFilter',
					'entityId' => 'department',
					'className' => \Bitrix\Im\Integration\UI\EntitySelector\DepartmentDataFilter::class,
				],
				[
					'id' => 'im.chatOnlyDataFilter',
					'entityId' => 'im-chat-only',
					'className' => \Bitrix\Im\V2\Integration\UI\EntitySelector\ChannelAndChatDataFilter::class,
				],
				[
					'id' => 'im.recentChatTypeDataFilter',
					'entityId' => 'im-recent-v2',
					'className' => \Bitrix\Im\V2\Integration\UI\EntitySelector\RecentChatTypeDataFilter::class,
				],
			],
			'entities' => [
				[
					'entityId' => 'im-bot',
					'provider' => [
						'moduleId' => 'im',
						'className' => \Bitrix\Im\Integration\UI\EntitySelector\BotProvider::class,
					],
				],
				[
					'entityId' => 'im-chat',
					'provider' => [
						'moduleId' => 'im',
						'className' => \Bitrix\Im\Integration\UI\EntitySelector\ChatProvider::class,
					],
				],
				[
					'entityId' => 'im-chat-user',
					'provider' => [
						'moduleId' => 'im',
						'className' => \Bitrix\Im\Integration\UI\EntitySelector\ChatUserProvider::class,
					],
				],
				[
					'entityId' => 'im-recent',
					'provider' => [
						'moduleId' => 'im',
						'className' => \Bitrix\Im\Integration\UI\EntitySelector\RecentChatProvider::class,
					],
				],
				[
					'entityId' => 'im-recent-v2',
					'provider' => [
						'moduleId' => 'im',
						'className' => \Bitrix\Im\V2\Integration\UI\EntitySelector\RecentProvider::class,
					],
				],
				[
					'entityId' => 'im-chat-only',
					'provider' => [
						'moduleId' => 'im',
						'className' => \Bitrix\Im\V2\Integration\UI\EntitySelector\ChatOnlyProvider::class,
					],
				],
			],
			'extensions' => ['im.entity-selector'],
		],
		'readonly' => true,
	],
	'messenger' => [
		'value' => [
			'brokers' => [
				'scheduled_messages_db' => [
					'type' => \Bitrix\Main\Messenger\Internals\Broker\DbBroker::TYPE_CODE,
					'params' => [
						'table' => \Bitrix\Im\Model\ScheduledMessageQueueTable::class,
						'module' => 'im',
					],
				],
			],
			'queues' => [
				/** @see \Bitrix\Im\V2\Async\QueueId */
				'im_department_tree_sync' => [
					'handler' => \Bitrix\Im\V2\Chat\Tree\Async\DepartmentTreeSyncReceiver::class,
					'retry_strategy' => [
						'max_retries' => 5,
						'delay' => 5,
						'multiplier' => 3,
					],
				],
				'im_scheduled_message_send' => [
					'broker' => 'scheduled_messages_db',
					'handler' => \Bitrix\Im\V2\Message\Scheduled\Async\ScheduledMessageSendReceiver::class,
					'limit' => 50,
					'total_processing_limit' => 100,
					/*
					Expected failures use a custom retry delay to spread load and are bounded by the sending window.
					This strategy limits retries for unexpected exceptions.
					*/
					'retry_strategy' => [
						'max_retries' => 7,
						'delay' => 60,
						'multiplier' => 2,
					],
				],
				'im_scheduled_message_cleanup' => [
					'broker' => 'scheduled_messages_db',
					'handler' => \Bitrix\Im\V2\Message\Scheduled\Async\ScheduledMessageCleanupReceiver::class,
					'limit' => 50,
					'total_processing_limit' => 100,
					'retry_strategy' => [
						'max_retries' => 10,
						'delay' => 60,
						'multiplier' => 2,
						'max_delay' => 600,
					],
				],
			],
		],
		'readonly' => true,
	],
	'aiassistant.marta' => [
		'value' => [
			'toolSets' => [
				Bitrix\Im\V2\Integration\AiAssistant\ToolSets\ImToolSet::class,
			],
		],
		'readonly' => true,
	],
];
