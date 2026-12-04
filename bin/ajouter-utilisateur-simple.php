#!/usr/bin/env php
<?php

/**
 * Ajoute un utilisateur simple (ROLE_USER) dans la base de production.
 *
 * Usage : php bin/ajouter-utilisateur-simple.php
 */

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

require_once dirname(__DIR__).'/vendor/autoload.php';

$kernel = new \App\Kernel($_SERVER['APP_ENV'] ?? 'dev', (bool) ($_SERVER['APP_DEBUG'] ?? true));
$kernel->boot();
$container = $kernel->getContainer();

/** @var EntityManagerInterface $em */
$em = $container->get('doctrine.orm.entity_manager');

/** @var UserPasswordHasherInterface $hasher */
$hasher = $container->get(UserPasswordHasherInterface::class);

// Vérifier si l'utilisateur existe déjà
$userRepo = $em->getRepository(User::class);
$existingUser = $userRepo->findOneBy(['email' => 'user@musee-humanite.fr']);

if ($existingUser) {
    echo "✅ L'utilisateur 'user@musee-humanite.fr' existe déjà.\n";
    echo "   Rôles : " . implode(', ', $existingUser->getRoles()) . "\n";
    exit(0);
}

// Créer un nouvel utilisateur
$user = new User();
$user->setEmail('user@musee-humanite.fr');
$user->setRoles(['ROLE_USER']); // Rôle simple, pas d'accès admin

// Hacher le mot de passe
$plainPassword = 'user2026';
$hashedPassword = $hasher->hashPassword($user, $plainPassword);
$user->setPassword($hashedPassword);

// Persister
$em->persist($user);
$em->flush();

echo "✅ Utilisateur simple créé avec succès :\n";
echo "   Email    : user@musee-humanite.fr\n";
echo "   Password : user2026\n";
echo "   Rôles    : ROLE_USER\n";
echo "\n";
echo "Cet utilisateur peut :\n";
echo "  - Se connecter au musée\n";
echo "  - Voir le bouton de déconnexion\n";
echo "  - Mais PAS accéder à l'administration (/admin)\n";
echo "\n";
echo "Pour tester :\n";
echo "  1. Aller sur http://127.0.0.1:8001/connexion\n";
echo "  2. Saisir : user@musee-humanite.fr / user2026\n";
echo "  3. Observer : bouton 'Déconnexion' visible, mais PAS de bouton 'Administration'\n";
