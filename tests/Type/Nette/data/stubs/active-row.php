<?php

namespace PHPStan\Type\Nette\Data\Stubs\ActiveRow;

use Nette\Database\Table\ActiveRow;
use function PHPStan\Testing\assertType;

function test(ActiveRow $row): void
{
	foreach ($row as $column => $value) {
		assertType('string', $column);
		assertType('mixed', $value);
	}
}
