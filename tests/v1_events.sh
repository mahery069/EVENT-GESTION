#!/bin/bash

BASE_URL="http://localhost:8000/api/v1/events"

echo "=== Test 1: Liste des événements ==="
curl -s "$BASE_URL" > /tmp/v1_liste.json
cat /tmp/v1_liste.json
echo ""

echo "=== Test 2: Un élément (id=1) ==="
curl -s "$BASE_URL/1" > /tmp/v1_detail.json
cat /tmp/v1_detail.json
echo ""

echo "=== Test 3: 404 (id inexistant) ==="
curl -s "$BASE_URL/99999" > /tmp/v1_404.json
cat /tmp/v1_404.json
echo ""

echo "=== Test 4: Création (POST) ==="
curl -s -X POST "$BASE_URL" -H "Content-Type: application/json" \
  -d '{"titre":"Test Regression","date_debut":"2027-05-01 10:00","lieu":"Test lieu","capacite":50,"prix":1000,"statut":"brouillon","category_id":1}' > /tmp/v1_create.json
cat /tmp/v1_create.json
echo ""

echo "=== Test 5: Validation 400 (titre vide) ==="
curl -s -X POST "$BASE_URL" -H "Content-Type: application/json" \
  -d '{"titre":"","date_debut":"2027-05-01 10:00","lieu":"Test lieu","capacite":50,"prix":1000,"category_id":1}' > /tmp/v1_400.json
cat /tmp/v1_400.json
echo ""

echo "=== Test 6: Suppression (DELETE) ==="
# Récupérer l'ID créé
CREATED_ID=$(cat /tmp/v1_create.json | grep -o '"id":[0-9]*' | cut -d':' -f2)
if [ -n "$CREATED_ID" ]; then
  curl -s -X DELETE "$BASE_URL/$CREATED_ID" > /tmp/v1_delete.json
  cat /tmp/v1_delete.json
  echo ""
else
  echo "Impossible de récupérer l'ID pour la suppression"
fi

echo "=== Réponses sauvegardées dans /tmp/v1_*.json ==="
