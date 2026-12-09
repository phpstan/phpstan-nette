<?php

namespace PHPStan\Type\Nette\Data\Stubs\Html;

use Nette\Utils\Html;
use function PHPStan\Testing\assertType;

function test(Html $html): void
{
	foreach ($html as $key => $child) {
		assertType('int', $key);
		assertType('Nette\Utils\Html|string', $child);
	}
}
