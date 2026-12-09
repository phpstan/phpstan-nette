<?php declare(strict_types = 1);

namespace PHPStan\Stubs\Nette;

use Composer\InstalledVersions;
use PHPStan\PhpDoc\StubFilesExtension;
use function class_exists;
use function dirname;
use function version_compare;

class StubFilesExtensionLoader implements StubFilesExtension
{

	public function getFiles(): array
	{
		$stubsDir = dirname(__DIR__, 3) . '/stubs';
		$files = [];

		// nette/application 3.2.4 lets createComponent() return null, 3.2.10 declares the generics itself
		if ($this->isInstalledVersionBelow('nette/application', '3.2.4')) {
			$files[] = $stubsDir . '/Application/UI/Multiplier.stub';
		} elseif ($this->isInstalledVersionBelow('nette/application', '3.2.10')) {
			$files[] = $stubsDir . '/Application/UI/NullableMultiplier.stub';
		}

		return $files;
	}

	/**
	 * A version that is not known counts as an old one,
	 * so that the stubs for the old versions are loaded as they were before they depended on the version.
	 */
	private function isInstalledVersionBelow(string $package, string $version): bool
	{
		$installedVersion = $this->getInstalledVersion($package);

		return $installedVersion === null || version_compare($installedVersion, $version, '<');
	}

	protected function getInstalledVersion(string $package): ?string
	{
		if (!class_exists(InstalledVersions::class)) {
			return null;
		}

		foreach ($this->getInstalledPackages() as $installed) {
			// The PHPStan PHAR registers the packages it is built with as well, nette/utils among them
			if ($installed['root']['name'] === 'phpstan/phpstan-src') {
				continue;
			}

			$version = $installed['versions'][$package]['version'] ?? null;
			if ($version !== null) {
				return $version;
			}
		}

		return null;
	}

	/**
	 * @return array<array{root: array{name: string, ...}, versions: array<string, array{version?: string, ...}>}>
	 */
	protected function getInstalledPackages(): array
	{
		return InstalledVersions::getAllRawData();
	}

}
