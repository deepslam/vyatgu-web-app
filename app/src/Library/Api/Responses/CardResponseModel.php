<?php declare(strict_types=1);

namespace App\Library\Api\Responses;

use App\Library\Database\Card;
use Illuminate\Database\Eloquent\Collection;

final class CardResponseModel {
    public static function getInfo(Card $card): array {
        return [
            'card_id'          => $card->card_id,
            'board_id'         => $card->board_id,
            'column_id'        => $card->column_id,
            'sort_index'       => $card->sort_index,
            'title'            => $card->title,
            'content'          => $card->content,
            'color'            => $card->color,
            'is_archived'      => $card->is_archived,
            'created_datetime' => $card->created_datetime?->format('c'),
            'updated_datetime' => $card->updated_datetime?->format('c'),
        ];
    }

    /**
     * @param Card[] $cards
     */
    public static function getList(Collection $cards): array {
        $result = [];
        foreach ($cards as $card) {
            $result[] = self::getInfo($card);
        }
        return $result;
    }
}
