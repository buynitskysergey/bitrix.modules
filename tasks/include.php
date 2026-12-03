<?php

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

IncludeModuleLangFile($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/tasks/lang.php');

Loc::loadMessages(__FILE__);

$moduleRoot = $_SERVER['DOCUMENT_ROOT'] . BX_ROOT . '/modules/tasks';

require_once __DIR__ . '/autoload.php';
require_once $moduleRoot . '/tools.php';

require_once __DIR__ . '/include/internal_events.php';
require_once $moduleRoot . '/include/asset.php';
require_once $moduleRoot . '/include/migrate_recent_tasks.php';

// e2e provisioning controllers exist only in a developer checkout: dev/ is not shipped.
// Only dev/e2e is registered: the rest of dev/ holds scripts that run when included.
if (is_dir(__DIR__ . '/dev/e2e'))
{
	Loader::registerNamespace('Bitrix\\Tasks\\Rest\\Controllers\\Dev\\E2e', __DIR__ . '/dev/e2e');
}
