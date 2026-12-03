<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
{
	die();
}

// developer mode. Controller\Dev, not Dev: the action resolver only routes to classes
// under the module's controller namespaces from .settings.php.
if (is_dir(__DIR__ . '/dev'))
{
	\Bitrix\Main\Loader::registerNamespace('Bitrix\Recyclebin\Controller\Dev', __DIR__ . '/dev');
}
