<?php

namespace PHPStan\Type\Nette\Data\ArrayHashRecursiveIterator;

use Nette\Utils\ArrayHash;
use function PHPStan\Testing\assertType;

/**
 * @param ArrayHash<int> $hash
 */
function test(ArrayHash $hash): void
{
	assertType('RecursiveArrayIterator<(int|string), int>', $hash->getIterator());
	foreach ($hash as $key => $value) {
		assertType('(int|string)', $key);
		assertType('int', $value);
	}
}
