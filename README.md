# SmartChicken

API Laravel pour gérer une ferme de poulets : utilisateurs et rôles, blocs, vaccins, produits et commandes.

Le projet est en cours de développement. L'authentification n'est pas encore en place.

## Installation

Il faut PHP, Composer et MariaDB (ou MySQL).

```
git clone https://github.com/AlexandreGhost47/SmartChicken.git
cd SmartChicken
composer install
cp .env.example .env
php artisan key:generate
```

Renseigner la base de données dans `.env` (`DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), puis :

```
php artisan migrate
php artisan serve
```

L'API répond sur `http://127.0.0.1:8000/api`.

## Routes

Chaque ressource a les cinq routes habituelles :

```
GET     /api/{ressource}
POST    /api/{ressource}
GET     /api/{ressource}/{id}
PUT     /api/{ressource}/{id}
DELETE  /api/{ressource}/{id}
```

Ressources : `users`, `roles`, `permissions`, `blocs`, `vaccins`, `produits`, `commandes`.

Pour les liens entre tables :

```
/api/users/{id}/roles
/api/roles/{id}/permissions
/api/blocs/{id}/vaccins
```

Chacun accepte GET (lister), POST (ajouter) et DELETE (retirer).