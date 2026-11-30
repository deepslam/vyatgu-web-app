<?php declare(strict_types=1);

namespace App\Library\Api\Requests\Card;

use App\Library\Api\Parameters\BooleanParameter;
use App\Library\Api\Parameters\ColorParameter;
use App\Library\Api\Parameters\IdParameter;
use App\Library\Api\Parameters\ParameterAbstract;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Database\Card;

class EditCardRequest extends CardRequestAbstract {
    public private(set) Card $card;

    public function validate(): void {
        $this->requireAuthUser();
        $this->requireBoardExistsAndOwnedByUser($this->validatedData['board_id']);

        $this->card = $this->requireCard(
            $this->validatedData['card_id'],
            $this->validatedData['board_id'],
        );

        // Колонка и индекс сортировки обязательно должны быть для валидации.
        // А если они не переданы, то берём текущие из карточки.
        $columnId  = null;
        $sortIndex = null;

        $hasColumn    = array_key_exists('column_id', $this->validatedData);
        $hasSortIndex = array_key_exists('sort_index', $this->validatedData);
        if ($hasColumn || $hasSortIndex) {
            $columnId  = $hasColumn ? $this->validatedData['column_id'] : $this->card->column_id;
            $sortIndex = $hasSortIndex ? $this->validatedData['sort_index'] : $this->card->sort_index;
        }

        if ($columnId) {
            $this->requireBoardColumnExists($this->validatedData['board_id'], $columnId);
        }
        if ($sortIndex) {
            $this->requireAvailableCardSortPosition($columnId, $sortIndex);
        }
    }

    public function execute(): void {
        $this->card->board_id  = $this->validatedData['board_id'];

        /** @var ParameterAbstract $parameter */
        foreach ($this->getParameters() as $parameterName => $parameter) {
            if (!$parameter->isRequired() && array_key_exists($parameterName, $this->validatedData)) {
                $this->card->{$parameterName} = $this->validatedData[$parameterName];
            }
        }

        $this->card->save();
    }

    protected function getParameters(): array {
        return [
            'card_id'     => new IdParameter(),
            'board_id'    => new IdParameter(),
            'column_id'   => new IdParameter()->setRequired(false),
            'sort_index'  => new IdParameter()->setRequired(false)->setMinValue(0)->setMaxValue(255),
            'title'       => new StringParameter()->setRequired(false)->setMinLength(1)->setMaxLength(255),
            'content'     => new StringParameter()->setRequired(false)->setMaxLength(10240)->setNullable(),
            'color'       => new ColorParameter()->setRequired(false)->setNullable(),
            'is_archived' => new BooleanParameter()->setRequired(false)->setDefault(false),
        ];
    }
}
