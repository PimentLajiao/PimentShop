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

2. Démarrer les conteneurs Docker (PHP, Nginx, PostgreSQL, Mailpit) :

   ```bash
   make up
   ```

3. Installer les dépendances PHP :

   ```bash
   make inphp
   composer install
   ```

4. Créer le schéma de base de données :

   ```bash
   php bin/console doctrine:migrations:migrate
   ```

5. Charger les fixtures (données de démo : 12 produits) :

   ```bash
   php bin/console doctrine:fixtures:load
   exit
   ```

6. Installer et compiler les dépendances front (depuis l'hôte) :

   ```bash
   npm install
   npm run build
   ```

   Pendant le développement, préférer :

   ```bash
   npm run watch
   ```

7. (Optionnel) Initialiser le transport Messenger (table `messenger_messages`, non gérée par les migrations) :

   ```bash
   make inphp
   php bin/console messenger:setup-transports
   exit
   ```

## Lancer le projet

Une fois l'installation effectuée, au quotidien il suffit de :

```bash
make up
```

- Site : http://localhost:8080
- Mailpit (emails interceptés en dev) : http://localhost:8025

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

Les tests fonctionnels (ex. `tests/Controller/HomeControllerTest.php`,
`tests/Controller/ProductApiTest.php`) démarrent le kernel Symfony et exécutent de vraies requêtes
HTTP contre **la même base de données que le dev** (`DATABASE_URL` dans `.env.test` pointe
volontairement sur `app`, comme `.env.dev` ; `dbname_suffix` est désactivé pour l'environnement
`test` dans `config/packages/doctrine.yaml` pour éviter la redirection habituelle vers
`app_test`). Ces tests sont en lecture seule : ils n'altèrent pas les données de démo.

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
make inphp
php bin/console messenger:consume async
```

Une fois le message consommé, le fichier est écrit dans `var/exports/products.csv` et le
bouton "Télécharger le dernier export" apparaît sur la page de gestion des produits.

## Commandes utiles

| Commande      | Description                                  |
|---------------|-----------------------------------------------|
| `make up`     | Démarre les conteneurs Docker                 |
| `make down`   | Arrête les conteneurs Docker                  |
| `make inphp`  | Ouvre un shell dans le conteneur PHP           |
