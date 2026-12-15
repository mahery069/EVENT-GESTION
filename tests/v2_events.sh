#!/bin/bash

BASE_URL="http://localhost:8000/api/v2/events"

echo "=== Test 1: Liste des événements (avec enveloppe data/meta) ==="
curl -s "$BASE_URL" | python3 -m json.tool
echo ""

echo "=== Test 2: Pagination (page=1&limite=2) ==="
curl -s "$BASE_URL?page=1&limite=2" | python3 -m json.tool
echo ""

echo "=== Test 3: Filtre statut (statut=publie) ==="
curl -s "$BASE_URL?statut=publie" | python3 -m json.tool
echo ""

echo "=== Test 4: Filtre categorie (categorie=1) ==="
curl -s "$BASE_URL?categorie=1" | python3 -m json.tool
echo ""

echo "=== Test 5: Un élément (id=1) avec date_evenement et prix objet ==="
curl -s "$BASE_URL/1" | python3 -m json.tool
echo ""

echo "=== Test 6: 404 (id inexistant) avec format erreur v2 ==="
curl -s "$BASE_URL/99999" | python3 -m json.tool
echo ""

echo "=== Test 7: Création (POST) avec format v2 ==="
curl -s -X POST "$BASE_URL" -H "Content-Type: application/json" \
  -d '{"titre":"Test V2","date_debut":"2027-06-01 10:00","lieu":"Test V2 lieu","capacite":50,"prix":1000,"statut":"brouillon","category_id":1}' | python3 -m json.tool
echo ""

echo "=== Test 8: Validation 400 (titre vide) avec erreurs champ par champ ==="
curl -s -X POST "$BASE_URL" -H "Content-Type: application/json" \
  -d '{"titre":"","date_debut":"2027-06-01 10:00","lieu":"Test lieu","capacite":50,"prix":1000,"category_id":1}' | python3 -m json.tool
echo ""

echo "=== Tests v2 terminés ==="
