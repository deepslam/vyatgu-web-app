<?php declare(strict_types=1);

namespace App\Library\Api\Requests\Card;

use App\Library\Api\Parameters\IdParameter;
use App\Library\Database\Card;
use Illuminate\Database\Eloquent\Collection;

final class CardsRequest extends CardRequestAbstract {
    /** @var Card[] */
    public private(set) Collection $cards;

    public function validate(): void {
        $this->requireAuthUser();
        $this->requireBoardExistsAndOwnedByUser($this->validatedData['board_id']);
    }

    public function execute(): void {
        $this->cards = Card::where([
                'board_id'    => $this->validatedData['board_id'],
                'is_archived' => false,
            ])
            ->orderBy('column_id')
            ->orderBy('sort_index')
            ->get();
    }

    protected function getParameters(): array {
        return [
            'board_id' => new IdParameter(),
        ];
    }
}
