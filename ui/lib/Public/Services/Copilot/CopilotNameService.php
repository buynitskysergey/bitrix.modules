<?php

declare(strict_types=1);

namespace Bitrix\Ui\Public\Services\Copilot;

use Bitrix\Main\Application;
use Bitrix\Ui\Public\Enum\Copilot\CopilotAgentName;
use Bitrix\Ui\Public\Enum\Copilot\CopilotModelName;
use Bitrix\Ui\Public\Enum\Copilot\CopilotName;

class CopilotNameService
{
	private const CIS_ZONES = ['ru', 'by', 'kz', 'uz'];
	private static ?string $cachedZone = null;

	public function getCopilotName(): string
	{
		return $this->isWestZone() ? CopilotName::COPILOT->value : CopilotName::BITRIX_GPT->value;
	}

	/** @deprecated Use getAgentName() for the agent or getModelName() for the model. */
	public function getCopilotAgentName(): string
	{
		return $this->isWestZone() ? CopilotAgentName::COPILOT->value : CopilotModelName::BITRIX_GPT->value;
	}

	public function getAgentName(): string
	{
		return $this->isWestZone() ? CopilotAgentName::COPILOT->value : CopilotAgentName::BITRIX_GPT->value;
	}

	public function getModelName(): string
	{
		return $this->isWestZone() ? CopilotModelName::COPILOT->value : CopilotModelName::BITRIX_GPT->value;
	}

	private function isWestZone(): bool
	{
		$zone = $this->getPortalZone();

		return !in_array($zone, self::CIS_ZONES, true);
	}

	protected function getPortalZone(): string
	{
		if (self::$cachedZone === null)
		{
			self::$cachedZone = strtolower(Application::getInstance()->getLicense()->getRegion() ?? 'en');
		}

		return self::$cachedZone;
	}
}
