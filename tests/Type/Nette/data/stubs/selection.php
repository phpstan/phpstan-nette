<?php

namespace PHPStan\Type\Nette\Data\Stubs\Selection;

use Nette\Database\Table\ActiveRow;
use Nette\Database\Table\Selection;
use function PHPStan\Testing\assertType;

/**
 * @param Selection<ActiveRow> $selection
 */
function test(Selection $selection): void
{
	assertType('Nette\Database\Table\Selection<Nette\Database\Table\ActiveRow>', $selection->where('a')->limit(1));
	assertType('Nette\Database\Table\Selection<Nette\Database\Table\ActiveRow>', $selection->page(1, 10));
	assertType('int<0, max>', $selection->count());
	foreach ($selection as $row) {
		assertType('Nette\Database\Table\ActiveRow', $row);
	}
}
