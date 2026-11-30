<?php declare(strict_types=1);

namespace App\Library\Api\Requests\Board;

use App\Library\Api\Parameters\IdParameter;
use App\Library\Api\Requests\RequestAbstract;
use App\Library\Database\Board;
use App\Library\Database\BoardColumn;
use App\Library\Database\Card;
use App\Library\Database\Database;

class DeleteBoardRequest extends RequestAbstract {
    private Board $board;

    public function validate(): void {
        $this->requireAuthUser();
        $this->board = $this->requireBoardExistsAndOwnedByUser($this->validatedData['board_id']);
    }

    public function execute(): void {
        Database::getInstance()::transaction(function () {
            $boardId = $this->board->board_id;

            // Все карточки со всех колонок доски
            Card::where('board_id', $boardId)->delete();

            // Все колонки доски
            BoardColumn::where('board_id', $boardId)->delete();

            // Саму доску
            $this->board->delete();
        });
    }

    protected function getParameters(): array {
        return [
            'board_id'  => new IdParameter(),
        ];
    }
}
