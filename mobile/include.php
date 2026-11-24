<?php

use Bitrix\Main\EventManager;
use Bitrix\Main\EventResult;
use Bitrix\Main\Loader;
use Bitrix\Main\UI\Copyright;

Loader::registerNamespace('Bitrix\\Mobile\\Tab\\Preset', __DIR__ . '/lib/tab/Preset');

CModule::AddAutoloadClasses(
	'mobile',
	[
		'CMobileEvent' => 'classes/general/mobile_event.php',
		'CMobileHelper' => 'classes/general/mobile_helper.php',
		'MobileApplication' => 'classes/general/mobile_event.php',
	]
);

// Dev/QA tools live outside the shipped module tree, so they exist only in a developer checkout.
if (is_dir(__DIR__ . '/dev/public/my-company'))
{
	CModule::AddAutoloadClasses(
		'mobile',
		[
			'Bitrix\\Mobile\\Dev\\Integrator\\IntegratorMock' => 'dev/public/my-company/IntegratorMock.php',
			'Bitrix\\Mobile\\Controller\\IntegratorDev' => 'dev/public/my-company/IntegratorDevController.php',
			'Bitrix\\Mobile\\Dev\\MyCompany\\ImplementationSpecialistsSandbox'
				=> 'dev/public/my-company/ImplementationSpecialistsSandbox.php',
		]
	);
}

CJSCore::RegisterExt('mobile_voximplant', [
	'js' => '/bitrix/js/mobile/mobile_voximplant.js',
]);

CJSCore::RegisterExt('mobile_uploader', [
	'js' => ['/bitrix/js/mobile/uploader.js'],
	'rel' => [
		'ui.progressbarjs',
		'mobile_ui',
	],
]);

CJSCore::RegisterExt('mobile_ui', [
	'js' => '/bitrix/js/mobile/mobile_ui.js',
	'lang' => '/bitrix/modules/mobile/lang/' . LANGUAGE_ID . '/mobile_ui_messages.php',
	'css' => '/bitrix/js/mobile/css/mobile_ui.css',
	'rel' => ['mobile_fastclick', 'mobile_gesture'],
]);
CJSCore::RegisterExt('mobile_crm', [
	'js' => '/bitrix/js/mobile/mobile_crm.js',
	'lang' => '/bitrix/modules/mobile/lang/' . LANGUAGE_ID . '/crm_js_messages.php',
]);
CJSCore::RegisterExt('mobile_tools', [
	'js' => '/bitrix/js/mobile/mobile_tools.js',
	'lang' => '/bitrix/modules/mobile/lang/' . LANGUAGE_ID . '/mobile_tools_messages.php',
	'oninit' => function () {
		return [
			'lang_additional' => [
				'can_perform_calls' => \Bitrix\Main\Loader::includeModule('voximplant') && Bitrix\Voximplant\Security\Helper::canCurrentUserPerformCalls() ? 'Y' : 'N',
				'stafftrack_offices_in_app' => CMobileHelper::isOfficesOpenSupportedByStaffTrackMobile() ? 'Y' : 'N',
			],
		];
	},
]);
