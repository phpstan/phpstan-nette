<?php

namespace PHPStan\Type\Nette\Data\Stubs\ComponentModelContainer40;

use Nette\ComponentModel\Container;
use function PHPStan\Testing\assertType;

function test(Container $container): void
{
	assertType('array<Nette\ComponentModel\IComponent>', $container->getComponents());
}
