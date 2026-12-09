<?php declare(strict_types = 1);

namespace PHPStan\Stubs\Nette;

use Composer\InstalledVersions;
use PHPUnit\Framework\TestCase;
use function array_map;
use function dirname;

final class StubFilesExtensionLoaderTest extends TestCase
{

	private const NEWEST_VERSIONS = [
		'nette/application' => '3.3.1.0',
		'nette/caching' => '4.0.0.0',
		'nette/component-model' => '4.0.2.0',
		'nette/database' => '3.2.10.0',
		'nette/forms' => '3.3.2.0',
		'nette/http' => '3.4.2.0',
		'nette/utils' => '4.1.6.0',
	];

	/**
	 * @return iterable<string, array{array<string, string>, list<string>}>
	 */
	public static function dataGetFiles(): iterable
	{
		yield 'versions not known' => [
			[],
			[
				'Application/Routers/RouteList.stub',
				'Routing/Router.stub',
				'Application/UI/Multiplier.stub',
				'Caching/Cache.stub',
				'ComponentModel/Container.stub',
				'Database/ResultSet.stub',
				'Database/Table/ActiveRow.stub',
				'Database/Table/Selection.stub',
				'Forms/Rules.stub',
				'Forms/Container.stub',
				'Forms/Events.stub',
				'Http/SessionSection.stub',
				'Utils/Callback.stub',
				'Utils/ArrayHash.stub',
				'Utils/ArraysGenerics.stub',
				'Utils/Html.stub',
				'Utils/Paginator.stub',
			],
		];

		yield 'oldest versions' => [
			[
				'nette/application' => '3.0.0.0',
				'nette/caching' => '3.0.0.0',
				'nette/component-model' => '3.0.0.0',
				'nette/database' => '3.0.0.0',
				'nette/forms' => '3.0.0.0',
				'nette/http' => '3.0.0.0',
				'nette/utils' => '3.1.4.0',
			],
			[
				'Application/Routers/RouteList.stub',
				'Routing/Router.stub',
				'Application/UI/Multiplier.stub',
				'Caching/Cache.stub',
				'ComponentModel/Container.stub',
				'Database/ResultSet.stub',
				'Database/Table/ActiveRow.stub',
				'Database/Table/Selection.stub',
				'Forms/Rules.stub',
				'Forms/Container.stub',
				'Forms/Events.stub',
				'Http/SessionSection.stub',
				'Utils/Callback.stub',
				'Utils/ArrayHashRecursiveIterator.stub',
				'Utils/ArraysGenerics.stub',
				'Utils/Html.stub',
				'Utils/Paginator.stub',
			],
		];

		yield 'newest versions' => [
			self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/application 3.2.3' => [
			['nette/application' => '3.2.3.0'] + self::NEWEST_VERSIONS,
			[
				'Application/Routers/RouteList.stub',
				'Routing/Router.stub',
				'Application/UI/Multiplier.stub',
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/application 3.2.4' => [
			['nette/application' => '3.2.4.0'] + self::NEWEST_VERSIONS,
			[
				'Application/Routers/RouteList.stub',
				'Routing/Router.stub',
				'Application/UI/NullableMultiplier.stub',
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/application 3.2.9' => [
			['nette/application' => '3.2.9.0'] + self::NEWEST_VERSIONS,
			[
				'Application/Routers/RouteList.stub',
				'Routing/Router.stub',
				'Application/UI/NullableMultiplier.stub',
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/application 3.2.10' => [
			['nette/application' => '3.2.10.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/caching 3.4.0' => [
			['nette/caching' => '3.4.0.0'] + self::NEWEST_VERSIONS,
			[
				'Caching/Cache.stub',
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/caching 3.4.1' => [
			['nette/caching' => '3.4.1.0'] + self::NEWEST_VERSIONS,
			[
				'Caching/CacheCallbacks.stub',
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/caching 3.4.3' => [
			['nette/caching' => '3.4.3.0'] + self::NEWEST_VERSIONS,
			[
				'Caching/CacheCallbacks.stub',
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/component-model 3.0.3' => [
			['nette/component-model' => '3.0.3.0'] + self::NEWEST_VERSIONS,
			[
				'ComponentModel/Container.stub',
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/component-model 3.1.0' => [
			['nette/component-model' => '3.1.0.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/database 3.2.8' => [
			['nette/database' => '3.2.8.0'] + self::NEWEST_VERSIONS,
			[
				'Database/ResultSet.stub',
				'Database/Table/ActiveRow.stub',
				'Database/Table/Selection.stub',
			],
		];

		yield 'nette/database 3.2.9' => [
			['nette/database' => '3.2.9.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/forms 3.1.13' => [
			['nette/forms' => '3.1.13.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Forms/Rules.stub',
				'Forms/Container.stub',
				'Forms/Events.stub',
				'Utils/ArrayHash.stub',
			],
		];

		yield 'nette/forms 3.1.14' => [
			['nette/forms' => '3.1.14.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Forms/Container.stub',
				'Forms/Events.stub',
				'Utils/ArrayHash.stub',
			],
		];

		yield 'nette/forms 3.2.8' => [
			['nette/forms' => '3.2.8.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Forms/Container.stub',
				'Forms/Events.stub',
				'Utils/ArrayHash.stub',
			],
		];

		yield 'nette/forms 3.2.9' => [
			['nette/forms' => '3.2.9.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Forms/Container.stub',
				'Utils/ArrayHash.stub',
			],
		];

		yield 'nette/forms 3.2.9 with nette/utils 3.2.10' => [
			['nette/forms' => '3.2.9.0', 'nette/utils' => '3.2.10.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Forms/Container.stub',
				'Utils/Callback.stub',
				'Utils/ArrayHashRecursiveIterator.stub',
				'Utils/ArraysGenerics.stub',
				'Utils/Html.stub',
			],
		];

		yield 'nette/forms 3.2.10' => [
			['nette/forms' => '3.2.10.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/http 3.3.3' => [
			['nette/http' => '3.3.3.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Http/SessionSection.stub',
			],
		];

		yield 'nette/http 3.3.4' => [
			['nette/http' => '3.3.4.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
			],
		];

		yield 'nette/utils 3.2.9' => [
			['nette/utils' => '3.2.9.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Utils/Callback.stub',
				'Utils/ArrayHashRecursiveIterator.stub',
				'Utils/ArraysGenerics.stub',
				'Utils/Html.stub',
				'Utils/Paginator.stub',
			],
		];

		yield 'nette/utils 3.2.10' => [
			['nette/utils' => '3.2.10.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Utils/Callback.stub',
				'Utils/ArrayHashRecursiveIterator.stub',
				'Utils/ArraysGenerics.stub',
				'Utils/Html.stub',
			],
		];

		yield 'nette/utils 4.0.0' => [
			['nette/utils' => '4.0.0.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Utils/ArrayHash.stub',
				'Utils/ArraysGenerics.stub',
				'Utils/Html.stub',
				'Utils/Paginator.stub',
			],
		];

		yield 'nette/utils 4.0.1' => [
			['nette/utils' => '4.0.1.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Utils/ArraysGenerics.stub',
				'Utils/Html.stub',
			],
		];

		yield 'nette/utils 4.0.4' => [
			['nette/utils' => '4.0.4.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Utils/ArraysGenerics.stub',
				'Utils/Html.stub',
			],
		];

		yield 'nette/utils 4.0.5' => [
			['nette/utils' => '4.0.5.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Utils/Html.stub',
			],
		];

		yield 'nette/utils 4.1.2' => [
			['nette/utils' => '4.1.2.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
				'Utils/Html.stub',
			],
		];

		yield 'nette/utils 4.1.3' => [
			['nette/utils' => '4.1.3.0'] + self::NEWEST_VERSIONS,
			[
				'Database/Table/SelectionLimit.stub',
			],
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
