<?php

namespace PHPStan\Type\Nette\Data\Stubs\FormsRules;

use Nette\Forms\Rules;
use function PHPStan\Testing\assertType;

function test(Rules $rules): void
{
	foreach ($rules as $key => $rule) {
		assertType('int', $key);
		assertType('Nette\Forms\Rule', $rule);
	}
}
