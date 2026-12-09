<?php

namespace PHPStan\Type\Nette\Data\Stubs\RouteList;

use Nette\Application\Routers\RouteList;
use function PHPStan\Testing\assertType;

function test(RouteList $routeList): void
{
	assertType('Nette\Routing\Router', $routeList[0]);
}
