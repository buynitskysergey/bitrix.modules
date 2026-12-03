<?php

use Bitrix\Main\Loader;

$documentRoot = Loader::getDocumentRoot();
if (is_dir($documentRoot . '/bitrix/modules/ui/dev/'))
{
	// developer mode
	Loader::registerNamespace('Bitrix\\UI\\Controller\\Dev\\E2e', __DIR__ . '/dev/e2e');
	Loader::registerNamespace('Bitrix\Ui\Dev',	$documentRoot . '/bitrix/modules/ui/dev');
}

// Controllers of the prototype pages of ui.data-grid over CRM deals and tasks, as ui.dev.datagrid.<controller>.<action>.
// Only this directory is registered: the rest of dev holds scripts that run when included.
if (is_dir(__DIR__ . '/dev/datagrid/controller'))
{
	Loader::registerNamespace('Bitrix\UI\Controller\Dev\DataGrid', __DIR__ . '/dev/datagrid/controller');
}

Loader::registerAutoLoadClasses(null, [
	'Parsedown' => '/bitrix/modules/ui/vendor/erusev/parsedown/Parsedown.php'
]);
