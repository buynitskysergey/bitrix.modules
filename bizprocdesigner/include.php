<?php

if (!CBXFeatures::IsFeatureEnabled('BizProc'))
{
	return false;
}

// E2e provisioning controllers live under dev/e2e, which is not part of a shipped portal, so they
// exist only in a developer checkout. Under Controller\ and not Dev\, because the action resolver
// routes only to classes under the module's controller namespaces from .settings.php - and scoped to
// dev/e2e, not the whole dev/: the resolver reaches a class through Loader::autoLoad(), which
// require_once()s the matched file BEFORE Authentication, Csrf and processBeforeAction run. A wider
// namespace would turn every script under dev/ - 27 updaters with top-level side effects among them -
// into a file an unauthenticated request can include by naming it. Same scoping as crm/include.php.
if (is_dir(__DIR__ . '/dev/e2e'))
{
	\Bitrix\Main\Loader::registerNamespace('Bitrix\\BizprocDesigner\\Controller\\Dev\\E2e', __DIR__ . '/dev/e2e');
}
