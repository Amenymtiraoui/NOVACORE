<?php

namespace App\Controller\Admin;

use App\Entity\Salle;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ColorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * Gestion des six salles du musée.
 */
#[AdminRoute(path: '/salles', name: 'salle')]
class SalleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Salle::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('nom', 'Nom')
            ->setRequired(true)
            ->setHelp('Le nom affiché sur les cartes de salle et dans le menu.');

        yield TextField::new('slug', 'Adresse (slug)')
            ->setHelp('Laissez vide pour générer automatiquement à partir du nom. Une adresse saisie est conservée telle quelle : les liens du musée restent stables.');

        yield TextareaField::new('description', 'Description')
            ->setRequired(true)
            ->setHelp('Quelques lignes : ce que la salle raconte et ce qu’on y cherche.');

        yield ColorField::new('couleur', 'Couleur de la salle')
            ->setHelp('Couleur d\'accentuation de la salle, au format #RRGGBB.');

        yield TextField::new('image', 'Illustration')
            ->setHelp('Chemin de l\'illustration, par exemple media/salles/sante.svg.');
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Salle')
            ->setEntityLabelInPlural('Salles')
            ->setPageTitle(Crud::PAGE_INDEX, 'Les salles du musée')
            ->setPageTitle(Crud::PAGE_DETAIL, 'La salle')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier la salle')
            ->setPageTitle(Crud::PAGE_NEW, 'Ajouter une salle')
            ->setSearchFields(['nom', 'description'])
            ->setDefaultSort(['nom' => 'ASC'])
            ->setPaginatorPageSize(25);
    }
}
