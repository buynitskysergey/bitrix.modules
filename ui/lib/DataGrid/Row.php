<?php

namespace Bitrix\UI\DataGrid;

/**
 * A row of a page. Read-only cells and the options of a row only tell the client what to offer:
 * the data source checks a change of a cell on its own anyway.
 */
final class Row
{
	/**
	 * @param array<string, Counter> $counters counters by column id
	 * @param array<string, CellAction[]> $actions cell actions by column id
	 * @param array<string, bool> $quickActions false takes the quick action of the column away from the row
	 * @param array<string, bool> $editableCells false makes a cell of an editable column read-only in the row
	 * @param array<string, string[]> $options ids of the options the editor of an enum or stage column offers in the row
	 */
	public function __construct(
		public readonly int|string $id,
		public readonly array $values,
		public readonly bool $editable = false,
		public readonly array $counters = [],
		public readonly array $actions = [],
		public readonly array $quickActions = [],
		public readonly array $editableCells = [],
		public readonly array $options = [],
		/** The children of the row in a tree, such as the subtasks of a task; null for a row of a list. */
		public readonly ?int $childCount = null,
	)
	{
	}

	/**
	 * The row without the quick action of a column, as when the user may not run it here.
	 */
	public function withoutQuickAction(string $columnId): self
	{
		return new self(
			$this->id,
			$this->values,
			$this->editable,
			$this->counters,
			$this->actions,
			[$columnId => false] + $this->quickActions,
			$this->editableCells,
			$this->options,
			$this->childCount,
		);
	}

	/**
	 * The row with a cell the user may not change, though the column and the row are editable.
	 */
	public function withReadOnlyCell(string $columnId): self
	{
		return new self(
			$this->id,
			$this->values,
			$this->editable,
			$this->counters,
			$this->actions,
			$this->quickActions,
			array_replace($this->editableCells, [$columnId => false]),
			$this->options,
			$this->childCount,
		);
	}

	/**
	 * The row with the options of a column it allows, such as the statuses a task may move to.
	 *
	 * @param string[] $optionIds
	 */
	public function withOptions(string $columnId, array $optionIds): self
	{
		return new self(
			$this->id,
			$this->values,
			$this->editable,
			$this->counters,
			$this->actions,
			$this->quickActions,
			$this->editableCells,
			array_replace($this->options, [$columnId => $optionIds]),
			$this->childCount,
		);
	}

	/**
	 * The row with the count of its children in a tree.
	 */
	public function withChildCount(int $childCount): self
	{
		return new self(
			$this->id,
			$this->values,
			$this->editable,
			$this->counters,
			$this->actions,
			$this->quickActions,
			$this->editableCells,
			$this->options,
			max(0, $childCount),
		);
	}

	public function toArray(): array
	{
		$result = [
			'id' => $this->id,
			'values' => $this->values,
			'editable' => $this->editable,
		];

		if (!empty($this->counters))
		{
			$result['counters'] = array_map(static fn(Counter $counter) => $counter->toArray(), $this->counters);
		}

		if (!empty($this->actions))
		{
			$result['actions'] = array_map(
				static fn(array $actions) => array_map(static fn(CellAction $action) => $action->toArray(), $actions),
				$this->actions,
			);
		}

		if (!empty($this->quickActions))
		{
			$result['quickActions'] = array_map('boolval', $this->quickActions);
		}

		if (!empty($this->editableCells))
		{
			$result['editableCells'] = array_map('boolval', $this->editableCells);
		}

		if ($this->childCount !== null)
		{
			$result['childCount'] = $this->childCount;
		}

		if (!empty($this->options))
		{
			$result['options'] = array_map(
				static fn(array $optionIds) => array_values(array_map('strval', $optionIds)),
				$this->options,
			);
		}

		return $result;
	}
}
