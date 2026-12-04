<?php

namespace App\Controller\Admin;

use App\Entity\EtapeVisite;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

/**
 * Gestion des étapes de visite.
 *
 * C'est ici que l'on règle l'ordre (position) et le texte du guide.
 */
#[AdminRoute(path: '/etapes-de-visite', name: 'etape_visite')]
class EtapeVisiteCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return EtapeVisite::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield AssociationField::new('visite', 'Visite guidée')
            ->setRequired(true)
            ->setFormTypeOption('choice_label', 'titre');

        yield AssociationField::new('oeuvre', 'Œuvre visitée')
            ->setRequired(true)
            ->setFormTypeOption('choice_label', 'titre');

        yield IntegerField::new('position', 'Position')
            ->setRequired(true)
            ->setHelp('Numéro d\'étape dans la visite : 1, 2, 3…');

        yield TextareaField::new('texteGuide', 'Texte du guide')
            ->setRequired(true)
            ->setHelp('Ce que le guide dit au visiteur à cette étape. Deux ou trois phrases.');
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Étape de visite')
            ->setEntityLabelInPlural('Étapes de visite')
            ->setPageTitle(Crud::PAGE_INDEX, 'Les étapes des visites')
            ->setPageTitle(Crud::PAGE_DETAIL, 'L’étape')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier l’étape')
            ->setPageTitle(Crud::PAGE_NEW, 'Ajouter une étape')
            ->setSearchFields(['texteGuide'])
            ->setDefaultSort(['visite' => 'ASC', 'position' => 'ASC'])
            ->setPaginatorPageSize(30);
    }
}
