<?php

namespace PHPStan\Type\Nette\Data\Stubs\SessionSection;

use Nette\Http\SessionSection;
use function PHPStan\Testing\assertType;

function test(SessionSection $section): void
{
	foreach ($section as $key => $value) {
		assertType('string', $key);
		assertType('mixed', $value);
	}
}
