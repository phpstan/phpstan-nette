<?php

namespace PHPStan\Type\Nette\Data\Stubs\Cache341;

use Nette\Caching\Cache;
use function PHPStan\Testing\assertType;

function test(Cache $cache): void
{
	assertType('array<\'a\'|\'b\', mixed>', $cache->bulkLoad(['a', 'b'], function ($key) {
		assertType('\'a\'|\'b\'', $key);
		return 1;
	}));
	assertType('Closure(mixed ...): mixed', $cache->wrap(fn () => 1));
}
