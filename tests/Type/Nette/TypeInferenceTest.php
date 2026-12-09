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

		if (self::isInstalledVersionAtLeast('nette/application', '3.2.10')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/route-list.php');
		}

		if (self::isInstalledVersionAtLeast('nette/component-model', '4.0.0')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/component-model-container-40.php');
		} elseif (self::isInstalledVersionAtLeast('nette/component-model', '3.1.0')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/component-model-container-31.php');
		} else {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/component-model-container-30.php');
		}

		yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/forms-container.php');
		if (self::isInstalledVersionAtLeast('nette/forms', '3.3.2')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/forms-container-332.php');
		}
		yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/forms-rules.php');

		if (self::isInstalledVersionAtLeast('nette/http', '3.3.4')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/session-section.php');
		}

		if (self::isInstalledVersionAtLeast('nette/database', '3.0.0')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/active-row.php');
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/selection.php');
		}
		if (self::isInstalledVersionAtLeast('nette/database', '3.2.9')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/result-set-329.php');
		}

		if (self::isInstalledVersionAtLeast('nette/caching', '3.4.1')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/cache-341.php');
		}

		yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/arrays.php');
		yield from self::gatherAssertTypes(__DIR__ . '/data/stubs/html.php');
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
