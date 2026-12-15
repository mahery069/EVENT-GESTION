#!/usr/bin/env bash
# Tests API v1 participants — serveur requis : php -S localhost:8000 -t public
BASE="${1:-http://localhost:8000}"
FAIL=0
TS=$(date +%s)
EMAIL="test-v1-$TS@example.com"

check() { if [ "$2" -eq 0 ]; then echo "PASS  $1"; else echo "FAIL  $1"; FAIL=1; fi }

# 1. GET liste -> 200 + tableau JSON (PAS d'enveloppe data/meta en v1)
code=$(curl -s -o /tmp/p_v1_list.json -w "%{http_code}" "$BASE/api/v1/participants")
check "GET /api/v1/participants -> 200" "$([ "$code" = "200" ]; echo $?)"
check "reponse = tableau JSON" "$(head -c1 /tmp/p_v1_list.json | grep -q '\['; echo $?)"

# 2. POST creation -> 201 + Location
code=$(curl -s -o /tmp/p_v1_post.json -D /tmp/p_v1_post.h -w "%{http_code}" -X POST "$BASE/api/v1/participants" \
  -H "Content-Type: application/json" \
  -d "{\"nom\":\"Test V1 $TS\",\"email\":\"$EMAIL\",\"telephone\":\"0340000000\"}")
check "POST /api/v1/participants -> 201" "$([ "$code" = "201" ]; echo $?)"
grep -qi '^Location: /api/v1/participants/' /tmp/p_v1_post.h; check "en-tete Location present" "$?"
ID=$(python3 -c "import json;print(json.load(open('/tmp/p_v1_post.json'))['id'])" 2>/dev/null)
check "id retourne dans le JSON" "$([ -n "$ID" ]; echo $?)"

# 3. GET un element -> 200
code=$(curl -s -o /tmp/p_v1_one.json -w "%{http_code}" "$BASE/api/v1/participants/$ID")
check "GET /api/v1/participants/$ID -> 200" "$([ "$code" = "200" ]; echo $?)"
grep -q "\"email\": \"$EMAIL\"" /tmp/p_v1_one.json; check "email correct" "$?"

# 4. POST doublon email -> 409
code=$(curl -s -o /dev/null -w "%{http_code}" -X POST "$BASE/api/v1/participants" \
  -H "Content-Type: application/json" -d "{\"nom\":\"Doublon\",\"email\":\"$EMAIL\"}")
check "POST email deja pris -> 409" "$([ "$code" = "409" ]; echo $?)"

# 5. POST invalide -> 400 format { "erreur": "champ : message" }
code=$(curl -s -o /tmp/p_v1_bad.json -w "%{http_code}" -X POST "$BASE/api/v1/participants" \
  -H "Content-Type: application/json" -d '{"nom":"","email":"invalide"}')
check "POST invalide -> 400" "$([ "$code" = "400" ]; echo $?)"
grep -q '"erreur": "nom :' /tmp/p_v1_bad.json; check "format erreur v1" "$?"

# 6. GET inexistant -> 404 JSON
code=$(curl -s -o /tmp/p_v1_404.json -w "%{http_code}" "$BASE/api/v1/participants/99999")
check "GET /api/v1/participants/99999 -> 404" "$([ "$code" = "404" ]; echo $?)"
grep -q '"erreur"' /tmp/p_v1_404.json; check "corps 404 = JSON" "$?"

# 7. PUT -> 200
code=$(curl -s -o /tmp/p_v1_put.json -w "%{http_code}" -X PUT "$BASE/api/v1/participants/$ID" \
  -H "Content-Type: application/json" \
  -d "{\"nom\":\"Test V1 Modifie $TS\",\"email\":\"$EMAIL\"}")
check "PUT -> 200" "$([ "$code" = "200" ]; echo $?)"

# 8. DELETE -> 204 puis GET -> 404
code=$(curl -s -o /dev/null -w "%{http_code}" -X DELETE "$BASE/api/v1/participants/$ID")
check "DELETE -> 204" "$([ "$code" = "204" ]; echo $?)"
code=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/api/v1/participants/$ID")
check "GET apres delete -> 404" "$([ "$code" = "404" ]; echo $?)"

echo "---"
[ $FAIL -eq 0 ] && echo "Tous les tests v1 passent" || echo "Des tests v1 ont echoue"
exit $FAIL