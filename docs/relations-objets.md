# Relations entre objets – Helpdesk (Jour 2)

## Schéma simplifié

```
                      +----------------------+
                      |  <<abstract>> User   |
                      |----------------------|
                      | id, name, email      |
                      | getDisplayName()     |
                      | getRole() (abstraite)|
                      +----------+-----------+
                        est un   |   est un
                  +--------------+--------------+
                  |                             |
          +-------+------+            +---------+--------+
          |    Client    |            |    Technician    |
          | getRole()    |            | speciality       |
          +--------------+            | getRole()        |
                                      +------------------+

   +-------------------------+   crée (1)     Client / User
   |         Ticket          |-------------------------------->
   |-------------------------|   affecté à (0..1)  Technician
   | implements              |-------------------------------->
   |  NotifiableInterface    |
   |                         |   contient (0..n)
   |                         |<>------------------+
   +-------------------------+                    |
                                           +------+---------+
                                           |    Comment     |
                                           | implements     |
                                           |  Notifiable... |
                                           +----------------+

   <<interface>> NotifiableInterface : getNotificationMessage(): string
```

## Justification des relations

| Situation                                   | Classes            | Relation                 | Pourquoi                                                    |
|---------------------------------------------|--------------------|--------------------------|-------------------------------------------------------------|
| Un ticket est créé par un utilisateur       | Ticket, User       | Association (possède un) | Le ticket garde une référence vers son créateur.            |
| Un ticket peut être affecté à un technicien | Ticket, Technician | Association (0..1)       | Référence optionnelle (null), via assignTo() et unassign(). |
| Un ticket contient plusieurs commentaires   | Ticket, Comment    | Composition (contient)   | Le ticket gère sa collection de commentaires.               |
| Un technicien est un utilisateur spécialisé | Technician, User   | Héritage (est un)        | Il reprend id, nom, e-mail et ajoute une spécialité.        |
| Un commentaire est associé à un ticket      | Comment, Ticket    | Association              | Le commentaire garde une référence vers son ticket.         |

## Pourquoi Technician hérite de User, mais pas Ticket ?

L'héritage exprime une relation « est un ». Un technicien **est** un utilisateur. Un ticket **n'est pas**
un utilisateur : il a un créateur, un technicien et des commentaires (relation « possède un »).
Hériter de `User` donnerait à un ticket un nom, un e-mail et un rôle qui n'ont aucun sens métier.

## Association ou composition pour les commentaires ?

Dans ce projet, un commentaire est créé pour un ticket et ne peut pas être rattaché à deux tickets
à la fois (`LogicException` en cas de tentative). Le ticket gère donc le cycle de vie de sa collection
de commentaires : on retient une relation de **composition**. La relation avec le créateur et le
technicien est une simple **association**, car ces utilisateurs existent indépendamment du ticket.

## Implémentation d'interface

`Ticket` et `Comment` implémentent `NotifiableInterface`. Cette relation (« sait faire ») est différente
de l'héritage : elle impose un contrat de méthodes sans partager de code.
