<?php

namespace app\api\v1;

/**
 * Presenter v1 : format historique "plat" d'un participant.
 * Champs such : jamais de mot_de_passe ni de donnees utilisateur liees.
 */
class ParticipantPresenterV1
{
    public static function participant(array $p): array
    {
        return [
            'id'           => (int) $p['id'],
            'user_id'      => $p['user_id'] === null ? null : (int) $p['user_id'],
            'nom'          => $p['nom'],
            'email'        => $p['email'],
            'telephone'    => $p['telephone'],
            'date_creation' => $p['date_creation'],
        ];
    }

    public static function collection(array $participants): array
    {
        return array_map([self::class, 'participant'], $participants);
    }
}
