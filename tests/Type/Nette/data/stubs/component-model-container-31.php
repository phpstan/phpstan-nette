<?php

namespace PHPStan\Type\Nette\Data\Stubs\ComponentModelContainer31;

use Nette\ComponentModel\Container;
use function PHPStan\Testing\assertType;

function test(Container $container): void
{
	assertType('array<int|string, Nette\ComponentModel\IComponent>', $container->getComponents());
}
