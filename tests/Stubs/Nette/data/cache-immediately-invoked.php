<?php

namespace PHPStan\Stubs\Nette\Data\CacheImmediatelyInvoked;

use Exception;
use Nette\Caching\Cache;
use function PHPStan\Testing\assertType;

class FooException extends Exception
{

}

function test(Cache $cache): void
{
	try {
		$step = 'before';
		$cache->load('key', function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		assertType('\'before\'', $step);
	}

	try {
		$step = 'before';
		$cache->bulkLoad(['key'], function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		assertType('\'before\'', $step);
	}

	try {
		$step = 'before';
		$cache->call(function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		assertType('\'before\'', $step);
	}

	$step = 'before';
	try {
		$cache->wrap(function () {
			throw new FooException();
		});
		$step = 'after';
	} catch (FooException $e) {
		$step = 'caught';
	}
	assertType('\'after\'', $step);
}
