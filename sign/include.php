<?php

require_once __DIR__ . '/autoload.php';

if (file_exists(__DIR__ . '/dev/Env/Include.php'))
{
	require_once __DIR__ . '/dev/Env/Include.php';
}

// e2e provisioning controllers exist only in a developer checkout: dev/ is not shipped.
// Only dev/e2e is registered, not the whole dev/: the rest of it holds scripts that the
// autoloader would execute while resolving a crafted action name.
if (is_dir(__DIR__ . '/dev/e2e'))
{
	\Bitrix\Main\Loader::registerNamespace('Bitrix\\Sign\\Controller\\Dev\\E2e', __DIR__ . '/dev/e2e');
}