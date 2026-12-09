<?php

namespace PHPStan\Type\Nette\Data\Stubs\Arrays;

use Nette\Utils\Arrays;
use function PHPStan\Testing\assertType;

/**
 * @param array<string, int> $array
 */
function test(array $array): void
{
	assertType('array<string, string>', Arrays::map($array, function (int $value, string $key): string {
		assertType('int', $value);
		assertType('string', $key);
		return $key;
	}));
	assertType('bool', Arrays::some($array, function (int $value, string $key): bool {
		assertType('int', $value);
		return $value > 0;
	}));
	assertType('bool', Arrays::every($array, function (int $value, string $key): bool {
		assertType('int', $value);
		return $value > 0;
	}));
}
