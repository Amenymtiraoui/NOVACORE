<?php

namespace App\Controller\Admin;

use App\Entity\Visite;
use Doctrine\Common\Collections\Collection;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * Gestion des visites guidées.
 *
 * Les étapes sont modifiées depuis « Étapes de visite » : leur ordre et leur
 * texte de guide se règlent là-bas. Ici, on ne fait que les rattacher.
 */
#[AdminRoute(path: '/visites', name: 'visite')]
class VisiteCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Visite::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('titre', 'Titre')->setRequired(true);

        yield TextField::new('slug', 'Identifiant d’URL')
            ->setRequired(false)
            ->setHelp('Laissez vide pour le déduire du titre. Une fois l’adresse publiée, ne la changez plus : les liens existants pointent ici.');

        yield TextareaField::new('description', 'Description')->setRequired(true);

        yield IntegerField::new('duree', 'Durée (en minutes)')
            ->setRequired(true)
            ->setHelp('Durée annoncée au visiteur pour parcourir la visite.');

        yield AssociationField::new('etapes', 'Étapes de la visite')
            ->setRequired(false)
            ->setFormTypeOption('choice_label', 'texteGuide')
            ->formatValue(static fn (?Collection $etapes): ?string => null === $etapes ? null : sprintf('%d étape(s)', $etapes->count()))
            ->setHelp('Rattachez les étapes existantes. Pour en créer une nouvelle ou modifier son ordre, utilisez « Étapes de visite ».');
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Visite guidée')
            ->setEntityLabelInPlural('Visites guidées')
            ->setPageTitle(Crud::PAGE_INDEX, 'Les visites guidées')
            ->setPageTitle(Crud::PAGE_DETAIL, 'La visite guidée')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier la visite')
            ->setPageTitle(Crud::PAGE_NEW, 'Ajouter une visite guidée')
            ->setSearchFields(['titre', 'description'])
            ->setDefaultSort(['titre' => 'ASC'])
            ->setPaginatorPageSize(25);
    }
}
