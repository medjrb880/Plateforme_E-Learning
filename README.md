# Plateforme E-Learning

Une plateforme d'apprentissage en ligne développée avec Symfony 6.4.

## Fonctionnalités

### Espace Enseignant
- Créer, modifier et supprimer des cours
- Ajouter des modules (chapitres) à un cours
- Ajouter des leçons avec texte et vidéo (lien YouTube ou upload)
- Créer des quiz avec 3-5 questions QCM par module
- Tableau de bord avec statistiques

### Espace Étudiant
- Consulter la liste des cours disponibles
- Lire les modules et leçons
- Passer les quiz
- Voir les scores (minimum 50% pour valider)
- Suivi de progression (fonctionnalité créative)

### Authentification
- Inscription avec choix du rôle (Enseignant ou Étudiant)
- Connexion/Déconnexion
- Protection des pages selon le rôle

## Installation

### Prérequis
- PHP 8.1 ou supérieur
- Composer
- MySQL (via XAMPP)
- XAMPP installé et configuré

### Étapes d'installation

1. **Démarrer XAMPP**
   - Démarrer Apache et MySQL dans le panneau de contrôle XAMPP

2. **Créer la base de données**
   - Ouvrir phpMyAdmin (http://localhost/phpmyadmin)
   - Créer une nouvelle base de données nommée `plateforme_elearning`

3. **Configurer la base de données**
   - Le fichier `.env` est déjà configuré pour XAMPP:
   ```
   DATABASE_URL="mysql://root:@127.0.0.1:3306/plateforme_elearning?serverVersion=8.0.33&charset=utf8mb4"
   ```

4. **Installer les dépendances** (déjà fait)
   ```bash
   composer install
   ```

5. **Créer les tables de la base de données**
   ```bash
   php bin/console doctrine:migrations:migrate
   ```
   (Répondez "yes" quand demandé)

6. **Lancer le serveur de développement**
   ```bash
   php -S localhost:8000 -t public
   ```
   Ou utilisez le serveur Symfony si disponible:
   ```bash
   symfony server:start
   ```

7. **Accéder à l'application**
   - Ouvrir http://localhost:8000 dans votre navigateur

## Utilisation

### Créer un compte Enseignant
1. Cliquer sur "Inscription"
2. Remplir le formulaire
3. Sélectionner "Enseignant" comme rôle
4. Se connecter

### Créer un cours (Enseignant)
1. Aller dans "Tableau de bord"
2. Cliquer sur "Nouveau cours"
3. Remplir les informations (titre, description, image)
4. Ajouter des modules
5. Pour chaque module:
   - Ajouter des leçons (texte + vidéo optionnelle)
   - Créer un quiz (3-5 questions recommandées)

### S'inscrire comme Étudiant
1. Cliquer sur "Inscription"
2. Remplir le formulaire
3. Sélectionner "Étudiant" comme rôle
4. Se connecter

### Suivre un cours (Étudiant)
1. Voir la liste des cours disponibles
2. Cliquer sur un cours pour voir les modules
3. Commencer les leçons
4. Passer les quiz (score minimum 50% pour valider)
5. Suivre votre progression

## Structure du projet

```
Plateforme_E-Learning/
├── config/          # Configuration Symfony
├── public/          # Point d'entrée et fichiers publics
│   └── uploads/     # Images des cours
├── src/
│   ├── Controller/  # Contrôleurs
│   ├── Entity/      # Entités Doctrine
│   ├── Form/        # Formulaires
│   └── Repository/  # Repositories Doctrine
└── templates/       # Templates Twig
```

## Technologies utilisées

- Symfony 6.4 LTS
- Doctrine ORM
- Twig
- Bootstrap 5.3
- MySQL

## Notes importantes

- Les images des cours sont stockées dans `public/uploads/`
- Les mots de passe sont hashés avec l'algorithme automatique de Symfony
- Les rôles sont: `ROLE_ENSEIGNANT` et `ROLE_STUDENT`
- Le score minimum pour valider un quiz est de 50%

## Support

Pour toute question ou problème, consultez la documentation Symfony: https://symfony.com/doc/6.4/

