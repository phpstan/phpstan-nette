<?php

namespace PHPStan\Stubs\Nette\Data\CallbackImmediatelyInvoked;

use Exception;
use Nette\Utils\Callback;
use function PHPStan\Testing\assertType;

class FooException extends Exception
{

}

function test(): void
{
	try {
		$step = 'before';
		Callback::invoke(function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		assertType('\'before\'', $step);
	}

	try {
		$step = 'before';
		Callback::invokeArgs(function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		assertType('\'before\'', $step);
	}
}
