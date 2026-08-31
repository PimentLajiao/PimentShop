# PimentShop

## Prérequis

- [Docker](https://docs.docker.com/get-docker/) et Docker Compose
- `make`
- [Node.js](https://nodejs.org/) (npm) sur la machine hôte, pour compiler les assets front

## Installation

1. Cloner le dépôt puis se placer dedans :

   ```bash
   git clone <url-du-depot>
   cd PimentShop
   ```

2. Tout installer en une commande (conteneurs, dépendances PHP, schéma de base de données,
   fixtures, transport Messenger, dépendances et build front) :

   ```bash
   make init
   ```

   Cette commande enchaîne :

   ```bash
   docker compose up -d
   docker compose exec php composer install
   docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
   docker compose exec php php bin/console doctrine:fixtures:load --no-interaction
   docker compose exec php php bin/console messenger:setup-transports --no-interaction
   npm install
   npm run build
   ```

   L'initialisation du transport Messenger (table `messenger_messages`, non gérée par les
   migrations) n'est pas optionnelle : sans elle, l'export CSV asynchrone depuis l'admin (voir
   plus bas) échoue au premier déclenchement.

   Pendant le développement, préférer `npm run watch` à `npm run build` pour recompiler les
   assets à la volée.

## Lancer le projet

Une fois l'installation effectuée, au quotidien il suffit de :

```bash
make up
```

- Site : http://localhost:8080
- Mailpit (emails interceptés en dev) : http://localhost:8025 (non utilisé ici)

Pour arrêter les conteneurs :

```bash
make down
```

## Tests

Les tests (PHPUnit, unitaires et fonctionnels) se lancent dans le conteneur PHP :

```bash
make inphp
php bin/phpunit
```

Pour lancer un seul fichier de test :

```bash
php bin/phpunit tests/Service/CartServiceTest.php
```

### Liste des tests

| Fichier | Test | Vérifie |
|---|---|---|
| `tests/Service/CartServiceTest.php` | `testTotalSumsSubtotalsOfEveryCartLine` | Le total du panier est la somme correcte des sous-totaux (prix × quantité) de chaque ligne |
| `tests/Service/CartServiceTest.php` | `testTotalIsZeroWhenCartIsEmpty` | Le total d'un panier vide est `0` |
| `tests/Controller/HomeControllerTest.php` | `testHomepageRespondsSuccessfullyAndDisplaysEveryProduct` | La page d'accueil répond `200` et affiche autant de fiches produit qu'il y a de produits en base |
| `tests/Controller/ProductApiTest.php` | `testProductsEndpointReturnsAllProductsWithAValidApiKey` | `GET /api/products` avec une clé API valide répond `200` et renvoie tous les produits de la base |
| `tests/Controller/ProductApiTest.php` | `testProductsEndpointIsNotAccessibleWithoutAnApiKey` | `GET /api/products` sans en-tête `X-API-KEY` répond `401` |
| `tests/Controller/ProductApiTest.php` | `testProductsEndpointIsNotAccessibleWithAnInvalidApiKey` | `GET /api/products` avec une clé API invalide répond `401` |

Les tests fonctionnels (`HomeControllerTest`, `ProductApiTest`) démarrent le kernel Symfony et
exécutent de vraies requêtes HTTP contre **la même base de données que le dev** (`DATABASE_URL`
dans `.env.test` pointe volontairement sur `app`, comme `.env.dev` ; `dbname_suffix` est
désactivé pour l'environnement `test` dans `config/packages/doctrine.yaml` pour éviter la
redirection habituelle vers `app_test`). Ces tests sont en lecture seule : ils n'altèrent pas
les données de démo.

## API

Le point d'API `GET /api/products` renvoie l'intégralité des produits au format JSON (API
Platform). Il est protégé par une clé API : elle doit être passée dans l'en-tête `X-API-KEY`,
sinon la requête renvoie `401 Unauthorized`.

La clé est définie par la variable d'environnement `API_KEY` (voir `.env` ; à surcharger dans
`.env.local` en dehors d'un usage local).

```bash
curl -H "Accept: application/json" \
     -H "X-API-KEY: <valeur de API_KEY>" \
     http://localhost:8080/api/products
```

Réponse (extrait) :

```json
[
    {
        "id": 69,
        "name": "Piment d'Espelette",
        "description": "Originaire du Pays basque (France)...",
        "price": 1.99
    }
]
```

La documentation interactive (Swagger UI) est disponible sur http://localhost:8080/api — elle
nécessite aussi l'en-tête `X-API-KEY` pour tester les requêtes depuis l'interface.

### Tester l'API avec Bruno

Une collection [Bruno](https://www.usebruno.com/) est disponible dans `docs/PimentShop/`, pour
tester l'API de façon plus visuelle qu'en ligne de commande. Après l'avoir ouverte dans Bruno,
renseigne la valeur de la clé dans le champ secret `apiKey` de l'environnement
"PimentShop" (Bruno > environnement > variables secrètes) avant d'exécuter la requête.

## Export CSV

### En ligne de commande

La commande `app:products:export-csv` exporte l'ensemble des produits au format CSV
(`id,name,description,price`), dans le conteneur PHP :

```bash
make inphp
php bin/console app:products:export-csv
```

Par défaut, le fichier est écrit dans `products.csv` (à la racine du projet). Un chemin de
sortie peut être passé en argument (le dossier cible doit déjà exister) :

```bash
php bin/console app:products:export-csv var/produits.csv
```

### Depuis l'admin (asynchrone)

Le bouton "Exporter en CSV" de l'espace admin (`/admin/products`) déclenche le même export,
mais en tâche de fond via Messenger : la requête ne fait que mettre un message en file
d'attente (table `messenger_messages`) et redirige immédiatement, sans attendre la génération
du fichier.

**Un worker Messenger doit tourner** pour que l'export soit réellement traité — sans lui, le
message reste en attente indéfiniment et le lien "Télécharger le dernier export" n'apparaît
jamais :

```bash
make messenger
```

Une fois le message consommé, le fichier est écrit dans `var/exports/products.csv` et le
bouton "Télécharger le dernier export" apparaît sur la page de gestion des produits.

## Documentation

Le schéma des relations entre entités (format Mermaid) est disponible dans
[`docs/mermaid/entity-relationship-diagram.md`](docs/mermaid/entity-relationship-diagram.md).

## Commandes utiles

| Commande                       | Description                                                        |
|---------------------------------|---------------------------------------------------------------------|
| `make up`                       | Démarre les conteneurs Docker                                      |
| `make down`                     | Arrête les conteneurs Docker                                       |
| `make inphp`                    | Ouvre un shell dans le conteneur PHP                                |
| `make init`                     | Installe le projet de A à Z (voir "Installation")                  |
| `make console cmd="..."`        | Exécute une commande `bin/console`, ex. `make console cmd="cache:clear"` |
| `make messenger`                | Lance le worker Messenger (`messenger:consume async`)              |

## À propos de l'utilisation de Claude Code

Ce projet a été développé avec l'assistance de [Claude Code](https://claude.com/claude-code),
sous direction technique constante plutôt qu'en génération automatique laissée sans contrôle.

**Ce que j'ai porté moi-même :**
- Le choix et l'intégration des bundles et librairies du projet : VichUploaderBundle, API
  Platform, `symfony/string` (slugs), `doctrine/doctrine-fixtures-bundle`, Bootstrap et Webpack
  Encore.
- Les décisions d'architecture front, notamment l'usage des Twig Components
  (`ProductCard`, `Navbar`, `Alert`) : c'est une contrainte technique que j'ai posée, pas une
  initiative de l'outil.
- Le choix des données exposées par l'API et par l'export CSV : c'est une décision volontaire
  de ma part de ne pas y inclure le `slug` ni l'image du produit (détails internes non
  pertinents pour un consommateur externe de ces deux fonctionnalités), pas une omission.
- La gestion des slugs (URLs propres pour les fiches produit) de bout en bout : choix de
  `symfony/string` pour la génération, et exigence d'une contrainte d'unicité métier (deux
  produits ne peuvent pas partager le même nom, donc le même slug), imposée avant que
  n'importe qui d'autre s'en serve.
- La gestion de l'erreur de longueur sur le nom produit : la colonne SQL est limitée à 255
  caractères, j'ai exigé qu'une contrainte de validation équivalente existe côté formulaire
  pour ne jamais laisser une erreur SQL brute remonter à l'utilisateur.
- La gestion des secrets (mot de passe admin, clé API) : passés par variable d'environnement
  plutôt qu'en dur dans le code, avec `.env.local` comme mécanisme de
  surcharge pour tout ce qui dépasse un usage local, et une comparaison en temps constant
  (`hash_equals()`) pour la vérification de la clé API afin d'éviter une attaque par mesure de
  timing.

**Ce que j'ai fait corriger, avec des exemples concrets :**
- Des formulaires HTML écrits à la main dans les templates avec une gestion CSRF manuelle
  (`csrf_token()` / `isCsrfTokenValid()`) : j'ai demandé de généraliser l'usage du composant
  Form de Symfony avec un objet dédié (`AddToCartType` + `AddToCartData`, puis `DeleteFormType`
  pour les actions de suppression sans donnée à saisir).
- Une commande console écrite avec l'ancienne syntaxe (`extends Command` + `configure()`) :
  je l'ai renvoyé vers la documentation Symfony 7.4 à jour, ce qui a donné lieu à une
  réécriture en commande *invokable* (`__invoke()` + attributs `#[Argument]`).
- Un export CSV fait à la main avec `fputcsv` : j'ai imposé l'usage de la librairie
  `league/csv`, plus robuste et idiomatique.
- Une convention locale non respectée (le séparateur CSV `,` au lieu du `;` utilisé par Excel
  en France).

Cette collaboration illustre ma façon de travailler avec les outils d'IA générative : les
utiliser pour accélérer l'exécution, tout en gardant la main sur les décisions d'architecture
et en exerçant une revue de code rigoureuse sur ce qui est produit.
