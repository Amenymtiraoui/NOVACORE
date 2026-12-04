<?php

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Gestion des comptes de l'équipe du musée.
 *
 * Les mots de passe ne sont jamais stockés en clair : le champ reçoit soit
 * une empreinte existante (conservée telle quelle), soit un nouveau mot de
 * passe en clair, qui est haché avant d'être enregistré.
 */
#[AdminRoute(path: '/utilisateurs', name: 'utilisateur')]
class UserCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield EmailField::new('email', 'Adresse e-mail')
            ->setRequired(true)
            ->setHelp('C\'est cet identifiant que l\'équipe utilise pour se connecter.');

        yield ChoiceField::new('roles', 'Rôles')
            ->setChoices([
                'ROLE_USER' => 'ROLE_USER',
                'ROLE_ADMIN' => 'ROLE_ADMIN',
            ])
            ->allowMultipleChoices(true)
            ->renderAsBadges()
            ->setRequired(true)
            ->setHelp('ROLE_ADMIN donne accès à /admin. ROLE_USER est toujours ajouté automatiquement.');

        yield TextField::new('password', 'Mot de passe')
            ->setRequired(false)
            ->hideOnIndex()
            ->hideOnDetail()
            ->setHelp('Ce champ contient l\'empreinte (bcrypt) du mot de passe. Pour changer le mot de passe, effacez l\'empreinte et saisissez le nouveau mot de passe en clair : il sera haché automatiquement avant d\'être enregistré.');
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Utilisateur')
            ->setEntityLabelInPlural('Utilisateurs')
            ->setPageTitle(Crud::PAGE_INDEX, 'L\'équipe du musée')
            ->setPageTitle(Crud::PAGE_DETAIL, 'L\'utilisateur')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier l\'utilisateur')
            ->setPageTitle(Crud::PAGE_NEW, 'Ajouter un utilisateur')
            ->setSearchFields(['email'])
            ->setDefaultSort(['email' => 'ASC'])
            ->setPaginatorPageSize(25);
    }

    public function persistEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        if ($entityInstance instanceof User) {
            $motDePasse = trim($entityInstance->getPassword());

            if ('' !== $motDePasse && !$this->estEmpreinte($motDePasse)) {
                $entityInstance->setPassword($this->passwordHasher->hashPassword($entityInstance, $motDePasse));
            }
        }

        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        if ($entityInstance instanceof User) {
            $saisi = trim($entityInstance->getPassword());

            if ('' === $saisi) {
                // Champ laissé vide : on conserve l'empreinte existante.
                $original = $entityManager->getUnitOfWork()->getOriginalEntityData($entityInstance);
                $entityInstance->setPassword((string) ($original['password'] ?? ''));
            } elseif (!$this->estEmpreinte($saisi)) {
                $entityInstance->setPassword($this->passwordHasher->hashPassword($entityInstance, $saisi));
            }
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    /**
     * Vrai si la valeur ressemble déjà à une empreinte de mot de passe
     * (bcrypt ou argon2) : elle est alors conservée telle quelle.
     */
    private function estEmpreinte(string $valeur): bool
    {
        return str_starts_with($valeur, '$2y$')
            || str_starts_with($valeur, '$2a$')
            || str_starts_with($valeur, '$argon2');
    }
}
