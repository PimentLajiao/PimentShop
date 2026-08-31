# Diagramme entité-relation — PimentShop

Le projet ne compte qu'une seule entité Doctrine persistée : `Product`. Le panier est géré en
session (pas en base) et l'utilisateur admin est un compte `in_memory` (voir
`config/packages/security.yaml`) : ni l'un ni l'autre n'apparaît donc dans ce schéma.

```mermaid
erDiagram
    PRODUCT {
        int id PK
        string name
        string slug UK "nullable, généré depuis name"
        text description
        float price
        string image_name "nullable, géré par VichUploaderBundle"
        int image_size "nullable"
        datetime updated_at "nullable, date du dernier upload d'image"
    }
```
