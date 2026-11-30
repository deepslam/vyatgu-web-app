<?php declare(strict_types=1);

namespace App\Library\Api\Requests\Board;

use App\Library\Api\Parameters\BooleanParameter;
use App\Library\Api\Parameters\IdParameter;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Api\Requests\RequestAbstract;
use App\Library\Database\Board;

final class EditBoardRequest extends RequestAbstract {
    public private(set) Board $board;

    public function validate(): void {
        $this->requireAuthUser();
        $this->board = $this->requireBoardExistsAndOwnedByUser($this->validatedData['board_id']);
    }

    public function execute(): void {
        $this->board->title     = $this->validatedData['title'];
        $this->board->is_public = $this->validatedData['is_public'];
        $this->board->save();
    }

    protected function getParameters(): array {
        return [
            'board_id'  => (new IdParameter()),
            'title'     => (new StringParameter())->setMinLength(1)->setMaxLength(255),
            'is_public' => (new BooleanParameter())->setDefault(false),
        ];
    }
}
