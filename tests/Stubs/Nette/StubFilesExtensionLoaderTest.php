<?php declare(strict_types = 1);

namespace PHPStan\Stubs\Nette;

use Composer\InstalledVersions;
use PHPUnit\Framework\TestCase;
use function array_map;
use function dirname;

final class StubFilesExtensionLoaderTest extends TestCase
{

	/**
	 * @return iterable<string, array{array<string, string>, list<string>}>
	 */
	public static function dataGetFiles(): iterable
	{
		yield 'versions not known' => [
			[],
			[
				'Application/UI/Multiplier.stub',
			],
		];

		yield 'nette/application 3.2.3' => [
			['nette/application' => '3.2.3.0'],
			[
				'Application/UI/Multiplier.stub',
			],
		];

		yield 'nette/application 3.2.4' => [
			['nette/application' => '3.2.4.0'],
			[
				'Application/UI/NullableMultiplier.stub',
			],
		];

		yield 'nette/application 3.2.9' => [
			['nette/application' => '3.2.9.0'],
			[
				'Application/UI/NullableMultiplier.stub',
			],
		];

		yield 'nette/application 3.2.10' => [
			['nette/application' => '3.2.10.0'],
			[],
		];
	}

	/**
	 * @dataProvider dataGetFiles
	 * @param array<string, string> $versions
	 * @param list<string> $expectedFiles
	 */
	public function testGetFiles(array $versions, array $expectedFiles): void
	{
		$loader = new class ($versions) extends StubFilesExtensionLoader {

			/** @var array<string, string> */
			private array $versions;

			/**
			 * @param array<string, string> $versions
			 */
			public function __construct(array $versions)
			{
				$this->versions = $versions;
			}

			protected function getInstalledVersion(string $package): ?string
			{
				return $this->versions[$package] ?? null;
			}

		};

		$stubsDir = dirname(__DIR__, 3) . '/stubs';
		self::assertSame(
			array_map(static fn (string $file): string => $stubsDir . '/' . $file, $expectedFiles),
			$loader->getFiles(),
		);
	}

	public function testInstalledVersion(): void
	{
		$loader = new class extends StubFilesExtensionLoader {

			public function getVersion(string $package): ?string
			{
				return $this->getInstalledVersion($package);
			}

		};

		self::assertNotNull(InstalledVersions::getVersion('nette/application'));
		self::assertSame(InstalledVersions::getVersion('nette/application'), $loader->getVersion('nette/application'));
		self::assertNull($loader->getVersion('nette/not-installed'));
	}

	public function testInstalledVersionIgnoresPhpstanPhar(): void
	{
		$loader = new class extends StubFilesExtensionLoader {

			public function getVersion(string $package): ?string
			{
				return $this->getInstalledVersion($package);
			}

			protected function getInstalledPackages(): array
			{
				return [
					[
						'root' => ['name' => 'phpstan/phpstan-src'],
						'versions' => [
							'nette/di' => ['version' => '3.1.10.0'],
							'nette/utils' => ['version' => '3.2.10.0'],
						],
					],
					[
						'root' => ['name' => 'my/project'],
						'versions' => [
							'nette/forms' => [],
							'nette/utils' => ['version' => '4.1.6.0'],
						],
					],
				];
			}

		};

		self::assertSame('4.1.6.0', $loader->getVersion('nette/utils'));
		self::assertNull($loader->getVersion('nette/di'));
		self::assertNull($loader->getVersion('nette/forms'));
	}

}
