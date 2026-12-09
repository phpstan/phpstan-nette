<?php

namespace PHPStan\Type\Nette\Data\Stubs\Paginator;

use Nette\Utils\Paginator;
use function PHPStan\Testing\assertType;

function test(Paginator $paginator): void
{
	assertType('int<1, max>', $paginator->getItemsPerPage());
	assertType('int<0, max>', $paginator->getOffset());
}
