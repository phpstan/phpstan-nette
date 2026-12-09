<?php

namespace PHPStan\Stubs\Nette\Data\UtilsImmediatelyInvoked;

use Exception;
use Nette\Utils\Arrays;
use Nette\Utils\Helpers;
use function PHPStan\Testing\assertType;

class FooException extends Exception
{

}

function test(): void
{
	try {
		$step = 'before';
		Arrays::some([1], function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		assertType('\'before\'', $step);
	}

	try {
		$step = 'before';
		Arrays::every([1], function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		assertType('\'before\'', $step);
	}

	try {
		$step = 'before';
		Arrays::map([1], function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		assertType('\'before\'', $step);
	}

	try {
		$step = 'before';
		Helpers::capture(function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		assertType('\'before\'', $step);
	}
}
