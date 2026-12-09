<?php declare(strict_types = 1);

namespace PHPStan\Stubs\Nette;

use Nette\Utils\Callback;
use PHPStan\Testing\TypeInferenceTestCase;
use ReflectionClass;

final class ImmediatelyInvokedCallableStubTest extends TypeInferenceTestCase
{

	public static function dataFileAsserts(): iterable
	{
		yield from self::gatherAssertTypes(__DIR__ . '/data/cache-immediately-invoked.php');
		yield from self::gatherAssertTypes(__DIR__ . '/data/utils-immediately-invoked.php');

		// nette/utils 4.0 removed Callback::invoke() and invokeArgs()
		if (!(new ReflectionClass(Callback::class))->hasMethod('invoke')) {
			return;
		}

		yield from self::gatherAssertTypes(__DIR__ . '/data/callback-immediately-invoked.php');
	}

	/**
	 * @dataProvider dataFileAsserts
	 * @param mixed ...$args
	 */
	public function testFileAsserts(
		string $assertType,
		string $file,
		...$args
	): void
	{
		$this->assertFileAsserts($assertType, $file, ...$args);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../../extension.neon',
			__DIR__ . '/immediately-invoked.neon',
		];
	}

}
