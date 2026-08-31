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
   exit
   ```

4. Installer et compiler les dépendances front (depuis l'hôte) :

   ```bash
   npm install
   npm run build
   ```

   Pendant le développement, préférer :

   ```bash
   npm run watch
   ```

5. Créer le schéma de base de données :

   ```bash
   make inphp
   php bin/console doctrine:migrations:migrate
   ```

6. (Optionnel) Charger les fixtures :

   ```bash
   php bin/console doctrine:fixtures:load
   ```

7. (Optionnel) Initialiser le transport Messenger (table `messenger_messages`, non gérée par les migrations) :

   ```bash
   php bin/console messenger:setup-transports
   exit
   ```

8. Accéder à l'application :

   - Site : http://localhost:8080
   - Mailpit (emails interceptés en dev) : http://localhost:8025

## Commandes utiles

| Commande      | Description                                  |
|---------------|-----------------------------------------------|
| `make up`     | Démarre les conteneurs Docker                 |
| `make down`   | Arrête les conteneurs Docker                  |
| `make inphp`  | Ouvre un shell dans le conteneur PHP           |
