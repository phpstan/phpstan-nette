<?php

namespace PHPStan\Type\Nette\Data\Stubs\FormsContainer332;

use Nette\Forms\Container;
use function PHPStan\Testing\assertType;

function test(Container $container): void
{
	assertType('iterable<string, Nette\Forms\Control>', $container->controls);
}
