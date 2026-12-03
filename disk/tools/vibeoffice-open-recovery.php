<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli')
{
	http_response_code(404);
	exit(1);
}

if ($argc !== 5 || $argv[1] !== 'confirm-legacy-binding'
	|| preg_match('/\A[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}\z/Di', $argv[3]) !== 1
	|| preg_match('/\A[a-z0-9][a-z0-9_-]{0,63}\z/D', $argv[4]) !== 1)
{
	fwrite(STDERR, "Usage: php vibeoffice-open-recovery.php confirm-legacy-binding <document-root> <platform-id> <host-id>\n");
	exit(1);
}

$documentRoot = realpath($argv[2]);
if ($documentRoot === false || !is_file($documentRoot . '/bitrix/modules/main/cli/bootstrap.php'))
{
	fwrite(STDERR, "The document root is invalid.\n");
	exit(1);
}
$_SERVER['DOCUMENT_ROOT'] = $documentRoot;
$_SERVER['HTTP_HOST'] ??= 'localhost';
$_SERVER['REQUEST_URI'] = '/';
require $documentRoot . '/bitrix/modules/main/cli/bootstrap.php';

\Bitrix\Main\Loader::requireModule('disk');
$result = (new \Bitrix\Disk\Document\Vibeoffice\OpenRecoveryBinding())->confirmLegacyBinding(
	\Bitrix\Disk\Document\Vibeoffice\Clients\ProtocolClientFactory::create(), strtolower($argv[3]), $argv[4],
);
if (!$result->isSuccess())
{
	fwrite(STDERR, "Legacy binding was not confirmed. Check the verified HTTPS connection and expected identity.\n");
	exit(1);
}
fwrite(STDOUT, "Legacy open binding confirmed.\n");
