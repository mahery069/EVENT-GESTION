<?php

namespace app\helpers;

class Pagination
{
    /**
     * Calcule les données de pagination
     * 
     * @param int $totalItems Nombre total d'éléments
     * @param int $currentPage Page actuelle
     * @param int $perPage Nombre d'éléments par page
     * @return array Données de pagination
     */
    public static function paginate(int $totalItems, int $currentPage = 1, int $perPage = 10): array
    {
        $totalPages = (int) ceil($totalItems / $perPage);
        $currentPage = max(1, min($currentPage, $totalPages ?: 1));
        $offset = ($currentPage - 1) * $perPage;
        
        return [
            'current' => $currentPage,
            'total' => $totalPages,
            'per_page' => $perPage,
            'total_items' => $totalItems,
            'offset' => $offset,
            'has_prev' => $currentPage > 1,
            'has_next' => $currentPage < $totalPages,
            'prev_page' => $currentPage - 1,
            'next_page' => $currentPage + 1,
        ];
    }
    
    /**
     * Génère les liens de pagination
     * 
     * @param array $pagination Données de pagination
     * @param string $baseUrl URL de base
     * @param array $queryParams Paramètres GET supplémentaires à conserver
     * @return array Liste des liens de pagination
     */
    public static function generateLinks(array $pagination, string $baseUrl, array $queryParams = []): array
    {
        $links = [];
        $current = $pagination['current'];
        $total = $pagination['total'];
        
        // Lien précédent
        if ($pagination['has_prev']) {
            $links[] = [
                'page' => $pagination['prev_page'],
                'label' => '« Précédent',
                'url' => self::buildUrl($baseUrl, $pagination['prev_page'], $queryParams),
                'is_current' => false,
            ];
        }
        
        // Pages numérotées
        for ($i = 1; $i <= $total; $i++) {
            // Afficher la page courante, la première, la dernière, et les pages adjacentes
            if ($i == 1 || $i == $total || abs($i - $current) <= 2) {
                $links[] = [
                    'page' => $i,
                    'label' => (string) $i,
                    'url' => self::buildUrl($baseUrl, $i, $queryParams),
                    'is_current' => $i == $current,
                ];
            } elseif (abs($i - $current) == 3) {
                // Ellipsis
                $links[] = [
                    'page' => null,
                    'label' => '...',
                    'url' => null,
                    'is_current' => false,
                ];
            }
        }
        
        // Lien suivant
        if ($pagination['has_next']) {
            $links[] = [
                'page' => $pagination['next_page'],
                'label' => 'Suivant »',
                'url' => self::buildUrl($baseUrl, $pagination['next_page'], $queryParams),
                'is_current' => false,
            ];
        }
        
        return $links;
    }
    
    /**
     * Construit une URL avec les paramètres de page
     * 
     * @param string $baseUrl URL de base
     * @param int $page Numéro de page
     * @param array $queryParams Paramètres GET supplémentaires
     * @return string URL complète
     */
    private static function buildUrl(string $baseUrl, int $page, array $queryParams = []): string
    {
        $params = array_merge($queryParams, ['page' => $page]);
        return $baseUrl . '?' . http_build_query($params);
    }
    
    /**
     * Retourne le texte d'information de pagination
     * 
     * @param array $pagination Données de pagination
     * @return string Texte d'information
     */
    public static function getInfoText(array $pagination): string
    {
        $start = ($pagination['current'] - 1) * $pagination['per_page'] + 1;
        $end = min($pagination['current'] * $pagination['per_page'], $pagination['total_items']);
        
        return "Affichage de {$start} à {$end} sur {$pagination['total_items']} éléments";
    }
}
