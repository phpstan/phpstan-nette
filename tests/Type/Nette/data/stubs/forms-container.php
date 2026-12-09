<?php

namespace PHPStan\Type\Nette\Data\Stubs\FormsContainer;

use Nette\Forms\Container;
use Nette\Forms\Form;
use function PHPStan\Testing\assertType;

function test(Container $container, Form $form): void
{
	assertType('string', $container->name);
	assertType('string', $form->name);
	assertType('Nette\Utils\ArrayHash<mixed>', $container->values);
	assertType('Nette\Forms\Form|null', $container->form);
}
