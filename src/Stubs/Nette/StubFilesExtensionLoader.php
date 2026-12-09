<?php declare(strict_types = 1);

namespace PHPStan\Stubs\Nette;

use Composer\InstalledVersions;
use PHPStan\PhpDoc\StubFilesExtension;
use function class_exists;
use function dirname;
use function version_compare;

/**
 * Loads the stubs that only the older Nette versions need.
 * Newer versions declare the same or more precise PHPDocs themselves.
 */
class StubFilesExtensionLoader implements StubFilesExtension
{

	public function getFiles(): array
	{
		$stubsDir = dirname(__DIR__, 3) . '/stubs';
		$files = [];

		// nette/application 3.2.10 declares the generics of RouteList itself
		if ($this->isInstalledVersionBelow('nette/application', '3.2.10')) {
			$files[] = $stubsDir . '/Application/Routers/RouteList.stub';
			$files[] = $stubsDir . '/Routing/Router.stub';
		}

		// nette/application 3.2.4 lets createComponent() return null, 3.2.10 declares the generics itself
		if ($this->isInstalledVersionBelow('nette/application', '3.2.4')) {
			$files[] = $stubsDir . '/Application/UI/Multiplier.stub';
		} elseif ($this->isInstalledVersionBelow('nette/application', '3.2.10')) {
			$files[] = $stubsDir . '/Application/UI/NullableMultiplier.stub';
		}

		// nette/caching 3.4.1 declares the generator types, 4.0 also marks the callables immediately invoked
		if ($this->isInstalledVersionBelow('nette/caching', '3.4.1')) {
			$files[] = $stubsDir . '/Caching/Cache.stub';
		} elseif ($this->isInstalledVersionBelow('nette/caching', '4.0.0')) {
			$files[] = $stubsDir . '/Caching/CacheCallbacks.stub';
		}

		// nette/component-model 3.1 replaced getComponents(bool $deep, ?string $filterType): \Iterator with getComponents(): array
		if ($this->isInstalledVersionBelow('nette/component-model', '3.1.0')) {
			$files[] = $stubsDir . '/ComponentModel/Container.stub';
		}

		// nette/database 3.2.9 declares the generics of ResultSet, ActiveRow and Selection itself
		if ($this->isInstalledVersionBelow('nette/database', '3.2.9')) {
			$files[] = $stubsDir . '/Database/ResultSet.stub';
			$files[] = $stubsDir . '/Database/Table/ActiveRow.stub';
			$files[] = $stubsDir . '/Database/Table/Selection.stub';
		} else {
			$files[] = $stubsDir . '/Database/Table/SelectionLimit.stub';
		}

		// nette/forms 3.1.14 declares the generics of Rules
		if ($this->isInstalledVersionBelow('nette/forms', '3.1.14')) {
			$files[] = $stubsDir . '/Forms/Rules.stub';
		}

		// nette/forms 3.2.9 declares the event types and 3.2.10 the Container properties itself.
		// Form.stub is loaded together with Container.stub, which refers to Form.
		$formsContainerStub = $this->isInstalledVersionBelow('nette/forms', '3.2.10');
		if ($formsContainerStub) {
			$files[] = $stubsDir . '/Forms/Container.stub';
			$files[] = $stubsDir . '/Forms/Form.stub';
		}

		// nette/http 3.3.4 declares the generics of SessionSection itself
		if ($this->isInstalledVersionBelow('nette/http', '3.3.4')) {
			$files[] = $stubsDir . '/Http/SessionSection.stub';
		}

		// nette/utils 4.0 removed Callback::invoke() and invokeArgs()
		if ($this->isInstalledVersionBelow('nette/utils', '4.0.0')) {
			$files[] = $stubsDir . '/Utils/Callback.stub';
		}

		// ArrayHash::getIterator() returns \RecursiveArrayIterator before nette/utils 4.0, 4.0.1 declares the generics itself.
		// Forms/Container.stub refers to ArrayHash, so it needs ArrayHash.stub as well, which is the same as the original since 4.0.1.
		if ($this->getInstalledVersion('nette/utils') !== null && $this->isInstalledVersionBelow('nette/utils', '4.0.0')) {
			$files[] = $stubsDir . '/Utils/ArrayHashRecursiveIterator.stub';
		} elseif ($formsContainerStub || $this->isInstalledVersionBelow('nette/utils', '4.0.1')) {
			$files[] = $stubsDir . '/Utils/ArrayHash.stub';
		}

		// nette/utils 4.0.5 declares the generics of some(), every() and map() itself
		if ($this->isInstalledVersionBelow('nette/utils', '4.0.5')) {
			$files[] = $stubsDir . '/Utils/ArraysGenerics.stub';
		}

		// nette/utils 4.1.3 declares the generics of Html itself
		if ($this->isInstalledVersionBelow('nette/utils', '4.1.3')) {
			$files[] = $stubsDir . '/Utils/Html.stub';
		}

		// nette/utils 3.2.10 and 4.0.1 declare the Paginator return types themselves
		if (
			$this->isInstalledVersionBelow('nette/utils', '3.2.10')
			|| (!$this->isInstalledVersionBelow('nette/utils', '4.0.0') && $this->isInstalledVersionBelow('nette/utils', '4.0.1'))
		) {
			$files[] = $stubsDir . '/Utils/Paginator.stub';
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
