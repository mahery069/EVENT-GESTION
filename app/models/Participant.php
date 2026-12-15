<?php

namespace app\models;

use PDO;
use PDOException;

class Participant
{
    private const ALLOWED_SORT_COLUMNS = ['nom', 'email', 'telephone', 'date_creation'];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findPaginated(
        array $filters = [],
        int $page = 1,
        int $perPage = 10,
        string $sortBy = 'nom',
        string $sortOrder = 'ASC'
    ): array {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $sortBy = \in_array($sortBy, self::ALLOWED_SORT_COLUMNS, true) ? $sortBy : 'nom';
        $sortOrder = strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC';
        [$where, $params] = $this->buildFilters($filters);

        $sql = 'SELECT p.id, p.user_id, p.nom, p.email, p.telephone, p.date_creation
                FROM participants p ' . $where
            . " ORDER BY p.$sortBy $sortOrder LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countFiltered(array $filters = []): int
    {
        [$where, $params] = $this->buildFilters($filters);
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM participants p ' . $where);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Renvoie le participant et ses inscriptions via une seule requête SQL.
     * Les lignes jointes sont regroupées pour exposer une liste d'inscriptions.
     */
    public function findWithRegistrations(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT p.id, p.user_id, p.nom, p.email, p.telephone, p.date_creation,
                    r.id AS inscription_id, r.statut AS inscription_statut, r.total,
                    r.date_creation AS inscription_date,
                    e.id AS evenement_id, e.titre AS evenement_titre, e.date_debut AS evenement_date
             FROM participants p
             LEFT JOIN registrations r ON r.participant_id = p.id
             LEFT JOIN events e ON e.id = r.event_id
             WHERE p.id = ? AND p.deleted_at IS NULL
             ORDER BY r.date_creation DESC, r.id DESC"
        );
        $stmt->execute([$id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) {
            return null;
        }

        $participant = [
            'id' => (int) $rows[0]['id'],
            'user_id' => $rows[0]['user_id'] === null ? null : (int) $rows[0]['user_id'],
            'nom' => $rows[0]['nom'],
            'email' => $rows[0]['email'],
            'telephone' => $rows[0]['telephone'],
            'date_creation' => $rows[0]['date_creation'],
            'inscriptions' => [],
        ];
        foreach ($rows as $row) {
            if ($row['inscription_id'] === null) {
                continue;
            }
            $participant['inscriptions'][] = [
                'id' => (int) $row['inscription_id'],
                'statut' => $row['inscription_statut'],
                'total' => (float) $row['total'],
                'date_creation' => $row['inscription_date'],
                'evenement_id' => (int) $row['evenement_id'],
                'evenement_titre' => $row['evenement_titre'],
                'evenement_date' => $row['evenement_date'],
            ];
        }

        return $participant;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, user_id, nom, email, telephone, date_creation
             FROM participants
             WHERE id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Id du participant rattache a un compte utilisateur (null si aucun). */
    /**
     * Validation partagee des donnees participant (formulaire web + API).
     * Retourne ['ok' => bool, 'errors' => [...], 'data' => [...]]
     */
    public function valider(array $data, ?int $participantId = null): array
    {
        $nom = isset($data['nom']) && \is_string($data['nom']) ? trim($data['nom']) : '';
        $email = isset($data['email']) && \is_string($data['email'])
            ? strtolower(trim($data['email']))
            : '';
        $telephone = isset($data['telephone']) && \is_string($data['telephone'])
            ? trim($data['telephone'])
            : '';
        $errors = [];

        if ($nom === '' || mb_strlen($nom) > 100) {
            $errors['nom'] = 'Le nom est obligatoire et ne doit pas dépasser 100 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        } else {
            $existing = $participantId === null ? null : $this->find($participantId);
            $userIdToIgnore = $existing && $existing['user_id'] !== null ? (int) $existing['user_id'] : null;
            if (!$this->isEmailAvailable($email, $participantId, $userIdToIgnore)) {
                $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }
        if (mb_strlen($telephone) > 30 || ($telephone !== '' && !preg_match('/^[0-9+().\s-]+$/', $telephone))) {
            $errors['telephone'] = 'Le numéro de téléphone contient un format invalide.';
        }

        return [
            'ok' => $errors === [],
            'errors' => $errors,
            'data' => ['nom' => $nom, 'email' => $email, 'telephone' => $telephone !== '' ? $telephone : null],
        ];
    }

    public function findIdByUserId(int $userId): ?int
    {
        $stmt = $this->db->prepare(
            'SELECT id FROM participants WHERE user_id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$userId]);
        $id = $stmt->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    public function isEmailAvailable(string $email, ?int $participantId = null, ?int $userIdToIgnore = null): bool
    {
        $sql = 'SELECT 1 FROM participants WHERE email = ?';
        $params = [$email];
        if ($participantId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $participantId;
        }
        $stmt = $this->db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        if ($stmt->fetchColumn()) {
            return false;
        }

        $sql = 'SELECT 1 FROM users WHERE email = ?';
        $params = [$email];
        if ($userIdToIgnore !== null) {
            $sql .= ' AND id != ?';
            $params[] = $userIdToIgnore;
        }
        $stmt = $this->db->prepare($sql . ' LIMIT 1');

        $stmt->execute($params);
        return !$stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO participants (nom, email, telephone) VALUES (?, ?, ?)'
        );
        $stmt->execute([$data['nom'], $data['email'], $data['telephone']]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'UPDATE participants SET nom = ?, email = ?, telephone = ?
                 WHERE id = ? AND deleted_at IS NULL'
            );
            $stmt->execute([$data['nom'], $data['email'], $data['telephone'], $id]);
            if ($stmt->rowCount() === 0 && $this->find($id) === null) {
                $this->db->rollBack();
                return false;
            }

            $participant = $this->find($id);
            if ($participant !== null && $participant['user_id'] !== null) {
                $this->db->prepare('UPDATE users SET nom = ?, email = ? WHERE id = ?')
                    ->execute([$data['nom'], $data['email'], $participant['user_id']]);
            }
            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function hasActiveRegistrations(int $id): bool
    {
        $stmt = $this->db->prepare(
            "SELECT 1 FROM registrations WHERE participant_id = ? AND statut != 'annulee' LIMIT 1"
        );
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }

    public function softDelete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE participants
             SET deleted_at = datetime('now')
             WHERE id = ? AND deleted_at IS NULL
               AND NOT EXISTS (
                   SELECT 1 FROM registrations
                   WHERE registrations.participant_id = participants.id
                     AND registrations.statut != 'annulee'
               )"
        );
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    private function buildFilters(array $filters): array
    {
        $conditions = ['p.deleted_at IS NULL'];
        $params = [];
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $conditions[] = '(p.nom LIKE :search OR p.email LIKE :search OR p.telephone LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        $accountFilter = (string) ($filters['compte'] ?? '');
        if (\in_array($accountFilter, ['0', '1'], true)) {
            $conditions[] = $accountFilter === '1' ? 'p.user_id IS NOT NULL' : 'p.user_id IS NULL';
        }
        $registrationFilter = (string) ($filters['inscription'] ?? '');
        if (\in_array($registrationFilter, ['0', '1'], true)) {
            $exists = "EXISTS (SELECT 1 FROM registrations r WHERE r.participant_id = p.id AND r.statut != 'annulee')";
            $conditions[] = $registrationFilter === '1' ? $exists : 'NOT ' . $exists;
        }

        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }
}
