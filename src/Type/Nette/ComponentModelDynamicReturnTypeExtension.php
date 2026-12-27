<?php declare(strict_types = 1);

namespace PHPStan\Type\Nette;

use PhpParser\Node\Arg;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Scalar\String_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\Expr\TypeExpr;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Type\DynamicMethodReturnTypeExtension;
use PHPStan\Type\MixedType;
use PHPStan\Type\NullType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use function count;
use function explode;
use function sprintf;
use function strpos;
use function ucfirst;

class ComponentModelDynamicReturnTypeExtension implements DynamicMethodReturnTypeExtension
{

	public function getClass(): string
	{
		return 'Nette\ComponentModel\Container';
	}

	public function isMethodSupported(
		MethodReflection $methodReflection
	): bool
	{
		return $methodReflection->getName() === 'getComponent';
	}

	public function getTypeFromMethodCall(
		MethodReflection $methodReflection,
		MethodCall $methodCall,
		Scope $scope
	): Type
	{
		$calledOnType = $scope->getType($methodCall->var);
		$defaultType = $calledOnType->getMethod('createComponent', $scope)->getVariants()[0]->getReturnType();
		if ($defaultType->isSuperTypeOf(new ObjectType('Nette\ComponentModel\IComponent'))->yes()) {
			$defaultType = new MixedType();
		}
		$args = $methodCall->getArgs();
		if (count($args) < 1) {
			return $defaultType;
		}

		$throw = true;
		if (isset($args[1])) {
			$throwType = $scope->getType($args[1]->value);
			if (!$throwType->isTrue()->yes()) {
				$throw = false;
			}
		}

		if ($throw) {
			$defaultType = TypeCombinator::remove($defaultType, new NullType());
		}

		$argType = $scope->getType($args[0]->value);
		if (count($argType->getConstantStrings()) === 0) {
			return $defaultType;
		}

		$types = [];
		foreach ($argType->getConstantStrings() as $constantString) {
			$componentName = $constantString->getValue();

			if (strpos($componentName, '-') !== false) {
				$componentType = $calledOnType;
				$containerType = new ObjectType('Nette\ComponentModel\IContainer');
				$partArgs = $args;
				foreach (explode('-', $componentName) as $part) {
					if ($part === '' || !$containerType->isSuperTypeOf($componentType)->yes()) {
						$types[] = $defaultType;
						continue 2;
					}

					$partArgs[0] = new Arg(new String_($part));
					$componentType = $scope->getType(new MethodCall(new TypeExpr($componentType), 'getComponent', $partArgs));
				}

				$types[] = $componentType;
				continue;
			}

			$methodName = sprintf('createComponent%s', ucfirst($componentName));
			if (!$calledOnType->hasMethod($methodName)->yes()) {
				$types[] = $defaultType;
				continue;
			}

			$method = $calledOnType->getMethod($methodName, $scope);

			$types[] = ParametersAcceptorSelector::selectFromArgs(
				$scope,
				[new Arg(new String_($componentName))],
				$method->getVariants(),
			)->getReturnType();
		}

		return TypeCombinator::union(...$types);
	}

}
