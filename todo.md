# Base

## Role
- id
- libelle

## Utilisateur
- id
- idRole
- nom
- email
- motDePasse

## Categorie
- id
- libelle

## Produit
- id
- libelle
- idCategorie
- PU

## Panier
- id
- idUtilisateur
- date


## Panier_Produit
- idPanier
- idProduit
- qte
- PU

## Historique
- id
- idProduit
- PU
- date


# MIgration base
- table
sqlite3 database/vente.sqlite < migrations/06-12-26_01_init-table.sql

- donnees
sqlite3 database/vente.sqlite < migrations/06-12-26_02_init-donnees.sql