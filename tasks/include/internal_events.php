<?php

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Event;
use Bitrix\Main\EventManager;
use Bitrix\Main\EventResult;
use Bitrix\Tasks\Flow\Integration\AI\Copilot\RequestSender;
use Bitrix\Tasks\Flow\Integration\AI\Event\EfficiencyListener;
use Bitrix\Tasks\Internals\Task\Event\View\OnTaskFirstViewEvent;
use Bitrix\Tasks\Onboarding\Event\AddTaskEventListener;
use Bitrix\Tasks\Onboarding\Event\DeleteTaskEventListener;
use Bitrix\Tasks\Onboarding\Event\OnboardingCounterListener;
use Bitrix\Tasks\Onboarding\Event\ExpiredSoonEventListener;
use Bitrix\Tasks\Onboarding\Event\UpdateTaskEventListener;
use Bitrix\Tasks\Onboarding\Event\ViewTaskEventListener;
use Bitrix\Tasks\Replication\EventHandler\OnTaskCompleted\AfterCompletionReplicationHandler;
use Bitrix\Tasks\V2\Internal\EventHandler\AccessRequest;
use Bitrix\Tasks\V2\Internal\EventHandler\Reminder;
use Bitrix\Tasks\V2\Internal\Integration\Bizproc\EventHandler\ExpiredSoonTriggerScheduleListener;

$eventManager = EventManager::getInstance();

// region flow copilot
$eventManager->addEventHandler(
	'tasks',
	'onFlowEfficiencyChanged',
	static fn (Event $event): EventResult
		=> (new EfficiencyListener())->onFlowEfficiencyChanged($event)
);

$eventManager->addEventHandler(
	'tasks',
	'onFlowDataCollected',
	static fn (Event $event): EventResult
		=> (new RequestSender())->onFlowDataCollected($event)
);

$eventManager->addEventHandler(
	'tasks',
	'onAfterTasksFlowDelete',
	static fn (Event $event): EventResult
		=> ServiceLocator::getInstance()->get('tasks.flow.copilot.advice.service')->onFlowDeleted($event)
);

$eventManager->addEventHandler(
	'tasks',
	'onAfterTasksFlowDelete',
	static fn (Event $event): EventResult
		=> ServiceLocator::getInstance()->get('tasks.flow.copilot.collected.data.service')->onFlowDeleted($event)
);
// endregion

// region onboarding
$eventManager->addEventHandler(
	'tasks',
	'onTaskAdd',
	static fn (int $taskId, array $fields): EventResult
		=> AddTaskEventListener::getInstance()->onTaskAdd($taskId, $fields)
);

$eventManager->addEventHandler(
	'tasks',
	'onTaskAdd',
	static fn (int $taskId, array $fields, array $parameters = []): EventResult
		=> OnboardingCounterListener::getInstance()->onTaskAdd($taskId, $fields, $parameters)
);

$eventManager->addEventHandler(
	'tasks',
	'onTaskFirstView',
	static fn (OnTaskFirstViewEvent $event): EventResult
		=> ViewTaskEventListener::getInstance()->onTaskView($event)
);

$eventManager->addEventHandler(
	'tasks',
	'onTaskUpdate',
	static fn (int $taskId, array $changedFields, array $previousFields): EventResult
		=> UpdateTaskEventListener::getInstance()->onTaskUpdate($taskId, $changedFields, $previousFields)
);

$eventManager->addEventHandler(
	'tasks',
	'onTaskDelete',
	static fn (int $taskId): EventResult
		=> DeleteTaskEventListener::getInstance()->onTaskDelete($taskId)
);

$eventManager->addEventHandler(
	'tasks',
	'onTaskExpiredSoon',
	static fn (Event $event): EventResult
		=> ExpiredSoonEventListener::getInstance()->onTaskExpiredSoon(
			$event->getParameter('TASK_ID'),
			$event->getParameter('TASK')
	)
);
// endregion

// region reminder
$eventManager->addEventHandler(
	'tasks',
	'onTaskUpdateInternal',
	static function (Event $event): void
	{
		$before = $event->getParameter('before');
		$after = $event->getParameter('after');
		$changedAt = $event->getParameter('changedAt');

		Reminder::onTaskUpdate($before, $after, $changedAt);
	},
);
// endregion

// region regular after_completion
$eventManager->addEventHandler(
	'tasks',
	'onTaskUpdateInternal',
	static function (Event $event): void
	{
		$before = $event->getParameter('before');
		$after = $event->getParameter('after');

		AfterCompletionReplicationHandler::onTaskUpdate($before, $after);
	}
);
// endregion

// region access
$eventManager->addEventHandler(
	'tasks',
	'onTaskDelete',
	static fn (int $taskId): EventResult => AccessRequest::OnTaskDelete($taskId)
);

// endregion

// region expired soon trigger schedule
$eventManager->addEventHandler(
	'tasks',
	'onTaskUpdateInternal',
	static function (Event $event): void
	{
		$before = $event->getParameter('before');
		$after = $event->getParameter('after');

		ExpiredSoonTriggerScheduleListener::onTaskUpdateInternal($before, $after);
	}
);
// endregion
