<?php

namespace App\Controller\Admin;

use App\Entity\Exposition;
use App\Enum\TypeExposition;
use Doctrine\Common\Collections\Collection;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * Gestion des expositions permanentes et éphémères.
 */
#[AdminRoute(path: '/expositions', name: 'exposition')]
class ExpositionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Exposition::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('titre', 'Titre')->setRequired(true);

        yield TextField::new('slug', 'Adresse (slug)')
            ->setHelp('Laissez vide pour générer automatiquement à partir du titre.');

        yield TextareaField::new('description', 'Description')->setRequired(true);

        yield ChoiceField::new('type', 'Type')
            ->setChoices(array_combine(
                array_map(static fn (TypeExposition $type): string => $type->getLabel(), TypeExposition::cases()),
                TypeExposition::cases()
            ))
            ->renderAsBadges()
            ->setRequired(true)
            ->setHelp('Une exposition permanente n\'a pas de date de fin.');

        yield DateField::new('dateDebut', 'Date de début')->setRequired(true);

        yield DateField::new('dateFin', 'Date de fin')
            ->setHelp('Laisser vide pour une exposition permanente. La date de fin est requise pour une exposition éphémère.');

        yield AssociationField::new('oeuvres', 'Œuvres exposées')
            ->setRequired(false)
            ->setFormTypeOption('choice_label', 'titre')
            ->formatValue(static fn (?Collection $oeuvres): ?string => null === $oeuvres ? null : sprintf('%d œuvre(s)', $oeuvres->count()));
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Exposition')
            ->setEntityLabelInPlural('Expositions')
            ->setPageTitle(Crud::PAGE_INDEX, 'Les expositions du musée')
            ->setPageTitle(Crud::PAGE_DETAIL, 'L’exposition')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier l’exposition')
            ->setPageTitle(Crud::PAGE_NEW, 'Ajouter une exposition')
            ->setSearchFields(['titre', 'description'])
            ->setDefaultSort(['dateDebut' => 'DESC'])
            ->setPaginatorPageSize(25);
    }
}
