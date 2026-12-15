<?php

namespace app\api\v2;


class ParticipantPresenterV2
{
    public static function participant(array $p): array
    {
        return [
            'id'               => (int) $p['id'],
            'nom'              => $p['nom'],
            'contact'          => [
                'email'     => $p['email'],
                'telephone' => $p['telephone'],
            ],
            'date_inscription' => $p['date_creation'],
        ];
    }

    /** Collection avec enveloppe : { "data": [...], "meta": { total, page, limite } } */
    public static function collection(array $participants, int $total, int $page, int $limite): array
    {
        return [
            'data' => array_map([self::class, 'participant'], $participants),
            'meta' => [
                'total'  => $total,
                'page'   => $page,
                'limite' => $limite,
            ],
        ];
    }
}