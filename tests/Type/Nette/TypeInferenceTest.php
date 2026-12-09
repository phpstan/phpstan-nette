<?php declare(strict_types = 1);

namespace PHPStan\Type\Nette;

use Composer\InstalledVersions;
use OutOfBoundsException;
use PHPStan\Testing\TypeInferenceTestCase;
use function class_exists;
use function version_compare;

class TypeInferenceTest extends TypeInferenceTestCase
{

	public function dataFileAsserts(): iterable
	{
		if (self::isInstalledVersionAtLeast('nette/application', '3.2.4')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/multiplierApplication324.php');
		} else {
			yield from self::gatherAssertTypes(__DIR__ . '/data/multiplier.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/strings-length.php');

		yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/forms-container.php');

		if (self::isInstalledVersionAtLeast('nette/database', '3.0.0')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/active-row.php');
		}

		yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/paginator.php');
	}

	private static function isInstalledVersionAtLeast(string $package, string $version): bool
	{
		if (!class_exists(InstalledVersions::class)) {
			return false;
		}

		try {
			$installedVersion = InstalledVersions::getVersion($package);
		} catch (OutOfBoundsException $e) {
			return false;
		}

		return $installedVersion !== null && version_compare($installedVersion, $version, '>=');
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
		];
	}

}
