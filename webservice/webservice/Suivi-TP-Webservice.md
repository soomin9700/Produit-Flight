# Suivi — TP Webservices REST avec versions

**Binôme** : ………………………………………………
**Classe / promotion** : ………………………………………………
**Dépôt Git** : ………………………………………………

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Fait | 5 | 0c5278d |
| 1 | Isoler le modèle | Fait | 0 | 0c5278d |
| 2 | Première route API v1 | Fait | 5 | 54975ef |
| 3 | Codes HTTP et erreurs JSON | Fait | 10 | f3fef74 |
| 4 | POST, PUT, DELETE | Fait | 10 | 1db4b5d |
| 5 | Validation et format d'erreur v1 | Fait | 5 | 3bd1c1d |
| 6 | Pourquoi versionner (exercice) | Fait | 10 | 6d70740 |
| 7 | Version 2 | À faire | | |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | À faire | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```bash
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:07:43 GMT
Connection: close
X-Powered-By: PHP/8.2.34
Set-Cookie: tracy-session=57bb7c6982; expires=Wed, 15 Dec 2027 13:07:43 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

[]
```

### Partie 3 — 404 JSON

```
curl -i http://localhost:8000/api/v1/inconnu             # 404 + JSON
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:51:56 GMT
Connection: close
X-Powered-By: PHP/8.2.31
Set-Cookie: tracy-session=c00d0288dc; expires=Wed, 15 Dec 2027 14:51:56 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"Route introuvable"}


itu@fahasoavana:~/Documents/Miantsa/S5/Fondamentaux-Flight/Produit-Flight$ curl -i http://localhost:8000/api/v1/commandes/99999     # 404 + JSON
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:52:28 GMT
Connection: close
X-Powered-By: PHP/8.2.31
Set-Cookie: tracy-session=f1d04f03c5; expires=Wed, 15 Dec 2027 14:52:28 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"error":"Commande introuvable"}

```

### Partie 4 — POST / PUT / DELETE

```bash

itu@itu-FMVNE7H1E:~/N/s5/MrRojo/Produit-Flight/database$ curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"idUtilisateur":4,"idStatut":1}'
HTTP/1.1 302 Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:33:37 GMT
Connection: close
X-Powered-By: PHP/8.2.34
Set-Cookie: tracy-session=3af867b26a; expires=Wed, 15 Dec 2027 13:33:37 GMT; Max-Age=31557600; path=/; HttpOnly
Location: /api/v1/commandes/3
Content-Type: application/json




{"id":3,"message":"Commande cr\u00e9\u00e9e"}itu@itu-FMVNE7H1E:~/N/s5/MrRojo/Produit-Flight/database$ 

```

```bash
itu@itu-FMVNE7H1E:~/N/s5/MrRojo/Produit-Flight/database$ curl -i -X PUT http://localhost:8000/api/v1/commandes/3 \
  -H "Content-Type: application/json" \
  -d '{"dateEcheance":"2026-12-20 18:00:00"}'
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:35:33 GMT
Connection: close
X-Powered-By: PHP/8.2.34
Set-Cookie: tracy-session=02803a26c2; expires=Wed, 15 Dec 2027 13:35:33 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json




{"message":"Commande modifi\u00e9e"}itu@itu-FMVNE7H1E:~/N/s5/MrRojo/Produit-Flight/database$ 
```

```bash
itu@itu-FMVNE7H1E:~/N/s5/MrRojo/Produit-Flight/database$ curl -i -X DELETE http://localhost:8000/api/v1/commandes/3
HTTP/1.1 204 No Content
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:37:12 GMT
Connection: close
X-Powered-By: PHP/8.2.34
Set-Cookie: tracy-session=2f4b4d8204; expires=Wed, 15 Dec 2027 13:37:12 GMT; Max-Age=31557600; path=/; HttpOnly
Content-type: text/html; charset=UTF-8

itu@itu-FMVNE7H1E:~/N/s5/MrRojo/Produit-Flight/database$ 
```

### Partie 5 — Validation (400)

```
curl -i -X POST http://localhost:8000/api/v1/commandes   -H "Content-Type: application/json" -d '{"idUtilisateur":"","montant":-5}'
HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:59:14 GMT
Connection: close
X-Powered-By: PHP/8.2.31
Set-Cookie: tracy-session=318e1552cf; expires=Wed, 15 Dec 2027 14:59:14 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"error":"Le champ idUtilisateur est obligatoire et doit \u00eatre un entier positif"}

```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | compatible | elle ne casse pas car elle n est qu un getters donc ils ignorent son existance  |
| 2 | Renommer `date_cmd` en `date_commande` | cassant | 	Les clients qui attendent date_cmd ne trouveront plus cette propriété.|
| 3 | Passer `montant` à un objet `{valeur, devise}` | cassant | car dans le front lorsqu on entre le montant alors il ne trouve pas le montant |
| 4 | Ajouter le paramètre facultatif `?statut=` | compatible | elle est facultatif donc  |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | cassant | car dans le front il n ya pas de data c est qui cause un variable undefinied |
| 6 | Renvoyer 404 au lieu d'une liste vide | cassant | car dans le front il porrait verifier la taille du table |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**
```bash
    HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:07:43 GMT
Connection: close
X-Powered-By: PHP/8.2.34
Set-Cookie: tracy-session=57bb7c6982; expires=Wed, 15 Dec 2027 13:07:43 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

[]
```

oui la json est toujours valider en renvoie 

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| | | | | |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


