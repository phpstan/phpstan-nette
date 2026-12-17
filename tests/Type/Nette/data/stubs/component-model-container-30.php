<?php

namespace PHPStan\Type\Nette\Data\Stubs\ComponentModelContainer30;

use Nette\ComponentModel\Container;
use Nette\Forms\Controls\TextInput;
use function PHPStan\Testing\assertType;

function test(Container $container): void
{
	assertType('Iterator<int|string, Nette\ComponentModel\IComponent>', $container->getComponents());
	assertType('Iterator<int|string, Nette\Forms\Controls\TextInput>', $container->getComponents(true, TextInput::class));
}
