<?php

namespace PHPStan\Type\Nette\Data\Stubs\ResultSet329;

use Nette\Database\ResultSet;
use function PHPStan\Testing\assertType;

function test(ResultSet $resultSet): void
{
	foreach ($resultSet as $key => $row) {
		assertType('int', $key);
		assertType('Nette\Database\Row', $row);
	}
}
