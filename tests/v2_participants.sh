#!/usr/bin/env bash
# Tests API v2 participants — serveur requis : php -S localhost:8000 -t public
BASE="${1:-http://localhost:8000}"
FAIL=0
TS=$(date +%s)
EMAIL="test-v2-$TS@example.com"

check() { if [ "$2" -eq 0 ]; then echo "PASS  $1"; else echo "FAIL  $1"; FAIL=1; fi }

# 1. Liste -> enveloppe data/meta
code=$(curl -s -o /tmp/p2_list.json -w "%{http_code}" "$BASE/api/v2/participants")
check "GET /api/v2/participants -> 200" "$([ "$code" = "200" ]; echo $?)"
grep -q '"data"' /tmp/p2_list.json; check "enveloppe data" "$?"
grep -q '"meta"' /tmp/p2_list.json; check "enveloppe meta" "$?"

# 2. Pagination ?page&limite
code=$(curl -s -o /tmp/p2_page.json -w "%{http_code}" "$BASE/api/v2/participants?page=1&limite=2")
check "?page=1&limite=2 -> 200" "$([ "$code" = "200" ]; echo $?)"
grep -q '"limite": 2' /tmp/p2_page.json; check "meta.limite = 2" "$?"
count=$(python3 -c "import json;print(len(json.load(open('/tmp/p2_page.json'))['data']))" 2>/dev/null)
check "2 elements max dans data" "$([ "$count" -le 2 ] 2>/dev/null; echo $?)"

# 3. Filtre ?recherche=
code=$(curl -s -o /tmp/p2_search.json -w "%{http_code}" "$BASE/api/v2/participants?recherche=Rakoto")
check "?recherche=Rakoto -> 200" "$([ "$code" = "200" ]; echo $?)"
grep -q '"nom": "Rakoto' /tmp/p2_search.json; check "filtre nom" "$?"

# 4. Format v2 : contact + date_inscription
code=$(curl -s -o /tmp/p2_one.json -w "%{http_code}" "$BASE/api/v2/participants/1")
check "GET /api/v2/participants/1 -> 200" "$([ "$code" = "200" ]; echo $?)"
grep -q '"contact"' /tmp/p2_one.json; check "champ contact" "$?"
grep -q '"date_inscription"' /tmp/p2_one.json; check "date_inscription" "$?"
grep -q '"telephone"' /tmp/p2_one.json; check "telephone dans contact" "$?"

# 5. POST -> 201 + Location + format v2
code=$(curl -s -o /tmp/p2_post.json -D /tmp/p2_post.h -w "%{http_code}" -X POST "$BASE/api/v2/participants" \
  -H "Content-Type: application/json" \
  -d "{\"nom\":\"Test V2 $TS\",\"email\":\"$EMAIL\",\"telephone\":\"0340000000\"}")
check "POST /api/v2/participants -> 201" "$([ "$code" = "201" ]; echo $?)"
grep -qi '^Location: /api/v2/participants/' /tmp/p2_post.h; check "Location v2" "$?"
ID=$(python3 -c "import json;print(json.load(open('/tmp/p2_post.json'))['id'])" 2>/dev/null)
grep -q '"contact"' /tmp/p2_post.json; check "reponse POST = format v2" "$?"

# 6. POST doublon -> 409 erreur structuree
code=$(curl -s -o /tmp/p2_dup.json -w "%{http_code}" -X POST "$BASE/api/v2/participants" \
  -H "Content-Type: application/json" -d "{\"nom\":\"Doublon\",\"email\":\"$EMAIL\"}")
check "POST doublon -> 409" "$([ "$code" = "409" ]; echo $?)"
grep -q '"champs"' /tmp/p2_dup.json; check "erreur v2 avec champs" "$?"

# 7. POST invalide -> 400 VALIDATION
code=$(curl -s -o /tmp/p2_bad.json -w "%{http_code}" -X POST "$BASE/api/v2/participants" \
  -H "Content-Type: application/json" -d '{"nom":"","email":"invalide"}')
check "POST invalide -> 400" "$([ "$code" = "400" ]; echo $?)"
grep -q '"code": "VALIDATION"' /tmp/p2_bad.json; check "code VALIDATION" "$?"
grep -q '"nom"' /tmp/p2_bad.json; check "champs.nom present" "$?"

# 8. GET inexistant -> 404 NOT_FOUND
code=$(curl -s -o /tmp/p2_404.json -w "%{http_code}" "$BASE/api/v2/participants/99999")
check "GET /api/v2/participants/99999 -> 404" "$([ "$code" = "404" ]; echo $?)"
grep -q '"code": "NOT_FOUND"' /tmp/p2_404.json; check "code NOT_FOUND" "$?"

# 9. PUT -> 200 format v2
code=$(curl -s -o /tmp/p2_put.json -w "%{http_code}" -X PUT "$BASE/api/v2/participants/$ID" \
  -H "Content-Type: application/json" \
  -d "{\"nom\":\"Test V2 Modifie $TS\",\"email\":\"$EMAIL\"}")
check "PUT -> 200" "$([ "$code" = "200" ]; echo $?)"
grep -q '"contact"' /tmp/p2_put.json; check "PUT = format v2" "$?"

# 10. DELETE -> 204 puis GET -> 404
code=$(curl -s -o /dev/null -w "%{http_code}" -X DELETE "$BASE/api/v2/participants/$ID")
check "DELETE -> 204" "$([ "$code" = "204" ]; echo $?)"
code=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/api/v2/participants/$ID")
check "GET apres delete -> 404" "$([ "$code" = "404" ]; echo $?)"

# 11. PAS d'en-tetes de deprecation sur v2
hdr=$(curl -s -D - -o /dev/null "$BASE/api/v2/participants")
echo "$hdr" | grep -qi '^Deprecation:'; check "pas de Deprecation sur v2" "$([ $? -ne 0 ]; echo $?)"
echo "$hdr" | grep -qi '^Sunset:'; check "pas de Sunset sur v2" "$([ $? -ne 0 ]; echo $?)"

echo "---"
[ $FAIL -eq 0 ] && echo "Tous les tests v2 passent" || echo "Des tests v2 ont echoue"
exit $FAIL
