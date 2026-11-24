<?php

use Bitrix\AI\Integration\Ui\EntitySelector\PromptCategoriesProvider;
use Bitrix\AI\Image\Url\Runtime;
use Bitrix\AI\Image\Url\RuntimeInterface;
use Bitrix\AI\Limiter\SharedMonthlyPoolService;
use Bitrix\Main\License\UrlProvider;

$domain = (new UrlProvider())->getTechDomain();
$serverListEndpoint = "https://ai-proxy.{$domain}/settings/config.json";

return [
	'controllers' => [
		'value' => [
			'namespaces' => [
				'\\Bitrix\\AI\\Controller' => 'api',
			],
			'defaultNamespace' => '\\Bitrix\\AI\\Controller',
		],
		'readonly' => true,
	],
	'aiproxy' => [
		'value' => [
			'serverListEndpoint' => $serverListEndpoint,
		],
		'readonly' => true,
	],
	'services' => [
		'value' => [
			RuntimeInterface::class => [
				'className' => Runtime::class,
				'singleton' => false,
			],
			SharedMonthlyPoolService::class => [
				'className' => SharedMonthlyPoolService::class,
			],
		],
		'readonly' => true,
	],
	'ui.entity-selector' => [
		'value' => [
			'entities' => [
				[
					'entityId' => 'prompt-category',
					'provider' => [
						'moduleId' => 'ai',
						'className' => PromptCategoriesProvider::class,
					],
				],
				'extensions' => ['ai.entity-selector'],
			],
		],
		'readonly' => true,
	],
];
