<?php declare(strict_types=1);

namespace App\Library\Api\Parameters;

class ArrayParameter extends ParameterAbstract {
    private IntegerParameter|StringParameter $keyParameter;
    private ParameterAbstract $valueParameter;

    private bool $isEmpty = false;

    public function __construct(IntegerParameter|StringParameter $keyParameter, ParameterAbstract $valueParameter) {
        $this->keyParameter   = $keyParameter;
        $this->valueParameter = $valueParameter;
    }

    public function allowEmpty(bool $isEmpty = true): static {
        $this->isEmpty = $isEmpty;
        return $this;
    }

    protected function validateInternal(string $parameterName, mixed $unverifiedParameterValue, array &$validatedData, array &$errors): void {
        if (!is_array($unverifiedParameterValue)) {
            $errors[$parameterName][] = ApiParameterErrors::INVALID_ARRAY;
            return;
        }

        if (!$unverifiedParameterValue && !$this->isEmpty) {
            $errors[$parameterName][] = ApiParameterErrors::EMPTY_ARRAY;
            return;
        }

        $keyErrors          = [];
        $valueErrors        = [];
        $keyValidatedData   = [];
        $valueValidatedData = [];

        $k = 0;
        foreach ($unverifiedParameterValue as $key => $value) {
            $name = "n{$k}";
            $this->keyParameter->validate($name, [$name => $key], $keyValidatedData, $keyErrors);
            $this->valueParameter->validate($name, [$name => $value], $valueValidatedData, $valueErrors);

            if ($keyErrors) {
                $errors[$parameterName][] = 'Key ' . $keyErrors[$name][0];
            }
            if ($valueErrors) {
                $errors[$parameterName][] = 'Value ' . $valueErrors[$name][0];
            }
            if ($errors) {
                return;
            }

            $k++;
        }

        $validatedData[$parameterName] = array_combine(array_values($keyValidatedData), array_values($valueValidatedData));
    }
}
