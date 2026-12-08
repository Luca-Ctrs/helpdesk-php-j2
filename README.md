# Helpdesk – Gestion des tickets (PHP orienté objet) – Jour 2

## Description

Le Helpdesk est une application interne de gestion des demandes informatiques. Les collaborateurs
créent des tickets, les techniciens les prennent en charge et échangent avec eux par commentaires.
L'application s'exécute en ligne de commande, sans base de données ni interface web pour le moment.

## Version de PHP

PHP 8.4 (vérifier avec `php -v`).

## Exécution des scripts

```bash
php examples/demo_relations.php        # relations entre objets
php examples/demo_inheritance.php      # héritage
php examples/demo_polymorphism.php     # interface et polymorphisme
```

## Tests

```bash
php tests/run-all.php                  # tous les tests
php tests/TicketTest.php               # relations
php tests/UserTest.php                 # héritage
php tests/NotificationTest.php         # interface et polymorphisme
```

Chaque contrôle affiche `[OK]` ou `[ECHEC]`. Un fichier se termine par un résumé et retourne un code d'erreur en cas d'échec.
Des conditions explicites sont utilisées à la place de `assert()`, car les assertions peuvent être désactivées par la configuration de PHP.

## Fonctionnalités du Jour 2

- **Relations entre objets** : un `Ticket` référence son créateur (`User`), peut être affecté à un
  `Technician` (`assignTo()`, `getAssignedTechnician()`, `unassign()`) et contient plusieurs `Comment`
  (`addComment()`, `getComments()`).
- **Héritage** : `User` est abstraite (id, nom, e-mail, `getDisplayName()`, `getRole()` abstraite) ;
  `Client` et `Technician` en héritent et redéfinissent `getRole()` ; `Technician` ajoute une spécialité.
- **Interface et polymorphisme** : `NotifiableInterface` est implémentée par `Ticket` et `Comment` ;
  `displayNotification()` accepte tout objet notifiable sans connaître sa classe.

## Organisation du projet

```
helpdesk-j2/
├── src/
│   ├── Entity/      User, Client, Technician, Ticket, Comment
│   ├── Contract/    NotifiableInterface
│   └── Service/     notifications.php (fonction displayNotification)
├── examples/        demo_relations.php, demo_inheritance.php, demo_polymorphism.php
├── tests/           TicketTest, UserTest, NotificationTest
└── docs/            relations-objets.md, bilan-jour-2.md
```

## Choix de conception

- La classe `Ticket` du Jour 1 est reprise et a évolué : propriétés privées, validation des priorités, des états et du titre,
  identifiant `readonly`. Elle est dans `src/Entity/`.
- `User` est abstraite, `getRole()` est abstraite : chaque classe enfant doit la définir.
- Le constructeur de `Ticket` reçoit un créateur (`User`) en dernier paramètre.
- `Technician` est typé dans `assignTo()` : seul un technicien peut être responsable d'un ticket.
- `Comment` garde une référence vers son ticket (rattachée par `Ticket::addComment()`), ce qui permet d'écrire
  « ... ajouté au ticket #12 ». Un commentaire ne peut appartenir qu'à un seul ticket.
- `User` valide l'adresse e-mail avec `filter_var()` et `FILTER_VALIDATE_EMAIL`.
- Pas d'espace de noms ni d'autoload : chargement par `require_once`.

## Difficultés rencontrées

- *(À compléter avec tes propres difficultés.)*
