<?php declare(strict_types=1);

namespace App\Library\Api\Requests\Card;

use App\Library\Api\Parameters\IdParameter;
use App\Library\Database\Card;

class DeleteCardRequest extends CardRequestAbstract {
    private Card $card;

    public function validate(): void {
        $this->requireAuthUser();
        $this->requireBoardExistsAndOwnedByUser($this->validatedData['board_id']);
        $this->card = $this->requireCard(
            $this->validatedData['card_id'],
            $this->validatedData['board_id'],
        );
    }

    public function execute(): void {
        $this->card->delete();
    }

    protected function getParameters(): array {
        return [
            'card_id'   => new IdParameter(),
            'board_id'  => new IdParameter(),
        ];
    }
}
