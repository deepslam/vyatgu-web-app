<?php declare(strict_types=1);

namespace App\Library\Api\Requests\Card;

use App\Library\Api\Parameters\BooleanParameter;
use App\Library\Api\Parameters\ColorParameter;
use App\Library\Api\Parameters\IdParameter;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Database\Card;

class CreateCardRequest extends CardRequestAbstract {
    public private(set) Card $card;

    public function validate(): void {
        $this->requireAuthUser();
        $this->requireBoardExistsAndOwnedByUser($this->validatedData['board_id']);
        $this->requireBoardColumnExists($this->validatedData['board_id'], $this->validatedData['column_id']);
        $this->requireAvailableCardSortPosition($this->validatedData['column_id'], $this->validatedData['sort_index']);
    }

    public function execute(): void {
        $card              = new Card();
        $card->board_id    = $this->validatedData['board_id'];
        $card->column_id   = $this->validatedData['column_id'];
        $card->sort_index  = $this->validatedData['sort_index'];
        $card->title       = $this->validatedData['title'];
        $card->is_archived = $this->validatedData['is_archived'];

        if (array_key_exists('content', $this->validatedData)) {
            $card->content = $this->validatedData['content'];
        }
        if (array_key_exists('color', $this->validatedData)) {
            $card->color = $this->validatedData['color'];
        }

        $card->save();
        $this->card = $card;
    }

    protected function getParameters(): array {
        return [
            'board_id'    => new IdParameter(),
            'column_id'   => new IdParameter(),
            'sort_index'  => new IdParameter()->setMinValue(0)->setMaxValue(255),
            'title'       => new StringParameter()->setMinLength(1)->setMaxLength(255),
            'content'     => new StringParameter()->setRequired(false)->setMaxLength(10240)->setNullable(),
            'color'       => new ColorParameter()->setRequired(false)->setNullable(),
            'is_archived' => new BooleanParameter()->setRequired(false)->setDefault(false),
        ];
    }
}
