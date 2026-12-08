# Bilan du Jour 2 – Questions de réflexion

**1. Pourquoi un ticket ne doit-il pas hériter de User ?**
Parce que l'héritage exprime une relation « est un » : un ticket n'est pas un utilisateur.
Il a un créateur, un technicien et des commentaires, c'est une relation « possède un ».
L'héritage donnerait au ticket un nom, un e-mail et un rôle sans aucun sens métier.

**2. Quel est l'intérêt de rendre User abstraite ?**
`User` regroupe ce que partagent tous les utilisateurs (id, nom, e-mail) sans duplication, mais un
utilisateur « générique » n'existe pas dans le métier : on crée un `Client` ou un `Technician`.
La classe abstraite empêche de l'instancier et impose aux enfants de définir `getRole()`.

**3. Quelle différence existe-t-il entre une classe abstraite et une interface ?**
Une classe abstraite peut contenir des propriétés et du code partagé, et une classe n'hérite que d'une
seule classe. Une interface ne contient que des signatures de méthodes (un contrat) et une classe peut
en implémenter plusieurs. L'héritage dit « est un », l'interface dit « sait faire ».

**4. Pourquoi utiliser une interface pour les notifications ?**
Pour que le code qui notifie dépende d'un contrat (`getNotificationMessage()`) et non d'une classe
précise. `Ticket`, `Comment` ou une future classe peuvent être notifiés de la même façon.

**5. Quel est l'intérêt du polymorphisme dans une application qui doit évoluer ?**
On peut ajouter de nouvelles classes qui respectent le même contrat sans modifier le code existant :
`displayNotification()` fonctionne avec un objet qui n'existait pas quand elle a été écrite.

**6. Pourquoi est-il préférable qu'un service dépende d'une interface plutôt que d'une classe concrète ?**
Le service est moins couplé : on peut remplacer l'implémentation (par exemple un autre canal de
notification) sans le modifier, et il est plus facile à tester avec un objet de remplacement.

**7. Dans quel cas une relation entre objets est-elle préférable à l'héritage ?**
Quand la relation est de type « possède un » ou « utilise un » plutôt que « est un » : un ticket
référence son créateur, son technicien et ses commentaires. On évite ainsi de créer des hiérarchies
artificielles et on garde des classes indépendantes.
