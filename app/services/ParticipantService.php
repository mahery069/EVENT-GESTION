<?php

namespace app\services;

use app\models\Participant;
use Flight;
use PDO;
use PDOException;

/**
 * Regles metier sur les participants : validation des saisies,
 * creation, modification, suppression logique.
 * L'acces aux donnees passe par le modele Participant.
 */
class ParticipantService
{
    private Participant $participants;

    public function __construct(PDO $db)
    {
        $this->participants = new Participant($db);
    }

    /**
     * Valide les donnees du formulaire participant.
     * Delegue au modele Participant::valider() — source unique partagee web + API.
     * Retourne ['ok' => bool, 'errors' => [...], 'data' => [...]]
     */
    public function validate(array $data, ?int $participantId = null): array
    {
        return $this->participants->valider($data, $participantId);
    }

    /**
     * Cree un participant. Retourne ['ok' => bool, 'id' => ?int, 'errors' => [...]]
     */
    public function create(array $data): array
    {
        $validated = $this->validate($data);
        if (!$validated['ok']) {
            return ['ok' => false, 'id' => null, 'errors' => $validated['errors'], 'data' => $validated['data']];
        }

        try {
            $id = $this->participants->create($validated['data']);
        } catch (PDOException $e) {
            if ($this->isDuplicateEmail($e)) {
                return ['ok' => false, 'id' => null, 'errors' => ['email' => 'Cette adresse e-mail est déjà utilisée.'], 'data' => $validated['data']];
            }
            throw $e;
        }

        AuditService::logAction('create', 'participant', $id, ['fields' => array_keys($validated['data'])]);
        return ['ok' => true, 'id' => $id, 'errors' => [], 'data' => $validated['data']];
    }

    /**
     * Modifie un participant. Retourne ['ok' => bool, 'errors' => [...]]
     */
    public function update(int $id, array $data): array
    {
        $validated = $this->validate($data, $id);
        if (!$validated['ok']) {
            return ['ok' => false, 'errors' => $validated['errors'], 'data' => $validated['data']];
        }

        try {
            if (!$this->participants->update($id, $validated['data'])) {
                return ['ok' => false, 'errors' => ['_404' => true], 'data' => $validated['data']];
            }
        } catch (PDOException $e) {
            if ($this->isDuplicateEmail($e)) {
                return ['ok' => false, 'errors' => ['email' => 'Cette adresse e-mail est déjà utilisée.'], 'data' => $validated['data']];
            }
            throw $e;
        }

        AuditService::logAction('update', 'participant', $id, ['fields' => array_keys($validated['data'])]);
        return ['ok' => true, 'errors' => [], 'data' => $validated['data']];
    }

    /**
     * Supprime logiquement un participant (refuse si inscriptions actives).
     * Retourne ['ok' => bool, 'error' => ?string]
     */
    public function delete(int $id): array
    {
        if ($this->participants->hasActiveRegistrations($id)) {
            return ['ok' => false, 'error' => 'Suppression refusée : ce participant a des inscriptions non annulées.'];
        }
        if (!$this->participants->softDelete($id)) {
            return ['ok' => false, 'error' => 'Le participant n’a pas pu être supprimé. Vérifiez ses inscriptions.'];
        }

        AuditService::logAction('delete', 'participant', $id, ['mode' => 'soft_delete']);
        return ['ok' => true, 'error' => null];
    }

    private function isDuplicateEmail(PDOException $e): bool
    {
        $message = strtolower($e->getMessage());
        return $e->getCode() === '23000'
            || (str_contains($message, 'unique constraint failed')
                && (str_contains($message, 'participants.email') || str_contains($message, 'users.email')));
    }
}
