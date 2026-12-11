<?php

namespace app\helpers;

class Pagination
{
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
    
    public static function generateLinks(array $pagination, string $baseUrl, array $queryParams = []): array
    {
        $links = [];
        $current = $pagination['current'];
        $total = $pagination['total'];
        
        if ($pagination['has_prev']) {
            $links[] = [
                'page' => $pagination['prev_page'],
                'label' => '« Précédent',
                'url' => self::buildUrl($baseUrl, $pagination['prev_page'], $queryParams),
                'is_current' => false,
            ];
        }
        
        for ($i = 1; $i <= $total; $i++) {
            if ($i == 1 || $i == $total || abs($i - $current) <= 2) {
                $links[] = [
                    'page' => $i,
                    'label' => (string) $i,
                    'url' => self::buildUrl($baseUrl, $i, $queryParams),
                    'is_current' => $i == $current,
                ];
            } elseif (abs($i - $current) == 3) {
                $links[] = [
                    'page' => null,
                    'label' => '...',
                    'url' => null,
                    'is_current' => false,
                ];
            }
        }
        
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
    
    private static function buildUrl(string $baseUrl, int $page, array $queryParams = []): string
    {
        $params = array_merge($queryParams, ['page' => $page]);
        return $baseUrl . '?' . http_build_query($params);
    }
    
    public static function getInfoText(array $pagination): string
    {
        $start = ($pagination['current'] - 1) * $pagination['per_page'] + 1;
        $end = min($pagination['current'] * $pagination['per_page'], $pagination['total_items']);
        
        return "Affichage de {$start} à {$end} sur {$pagination['total_items']} éléments";
    }
}
