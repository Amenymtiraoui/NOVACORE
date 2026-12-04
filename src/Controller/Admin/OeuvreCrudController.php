<?php

namespace App\Controller\Admin;

use App\Entity\Oeuvre;
use App\Entity\Salle;
use App\Enum\OrigineOeuvre;
use App\Enum\TypeOeuvre;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * Gestion des œuvres exposées par le musée.
 */
#[AdminRoute(path: '/oeuvres', name: 'oeuvre')]
class OeuvreCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Oeuvre::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('titre', 'Titre')
            ->setRequired(true);

        yield TextField::new('slug', 'Adresse (slug)')
            ->setHelp('Laissez vide pour générer automatiquement à partir du titre.');

        yield IntegerField::new('annee', 'Année')
            ->setRequired(true)
            ->setHelp('Entre 2006 et 2046. Au-delà de 2026, l’œuvre doit être marquée « Imaginée ».');

        yield ChoiceField::new('type', 'Type')
            ->setChoices(array_combine(
                array_map(static fn (TypeOeuvre $type): string => $type->getLabel(), TypeOeuvre::cases()),
                TypeOeuvre::cases()
            ))
            ->renderAsBadges()
            ->setRequired(true);

        yield ChoiceField::new('origine', 'Origine')
            ->setChoices(array_combine(
                array_map(static fn (OrigineOeuvre $origine): string => $origine->getLabel(), OrigineOeuvre::cases()),
                OrigineOeuvre::cases()
            ))
            ->renderAsBadges()
            ->setRequired(true);

        yield AssociationField::new('salle', 'Salle')
            ->setRequired(true)
            ->setFormTypeOption('choice_label', 'nom')
            ->formatValue(static fn (?Salle $salle): ?string => $salle?->getNom());

        yield TextField::new('auteur', 'Auteur ou équipe')
            ->setRequired(true);

        yield TextareaField::new('resume', 'Résumé')
            ->setRequired(true)
            ->setHelp('Deux phrases maximum : c\'est ce qui s\'affiche sur les cartes.');

        yield TextareaField::new('histoire', 'Histoire')
            ->setRequired(true)
            ->setHelp('Le récit complet de la réussite, tel qu\'il est lu sur la fiche.');

        yield TextareaField::new('actionProposee', 'Et vous ?')
            ->setRequired(true)
            ->setHelp('L\'action concrète proposée au visiteur : une chose à faire, pas une morale.');

        yield TextField::new('source', 'Source')
            ->setHelp('Obligatoire pour une année ≤ 2026 (article, DOI, loi, prix…). Laissez vide pour une œuvre imaginée.');

        yield BooleanField::new('imagine', 'Imaginée')
            ->setHelp('Cochez pour une œuvre de 2027 à 2046 : elle sera marquée « Imaginé » sur le site.');

        yield BooleanField::new('insolite', 'Insolite')
            ->setHelp('Cochez pour faire entrer l’œuvre dans la collection insolite.');

        yield TextField::new('image', 'Illustration')
            ->setHelp('Chemin de l\'illustration, par exemple media/oeuvres/crispr-cas9.svg.');

        yield TextField::new('creditImage', 'Crédit de l\'illustration')
            ->setHelp('Mention affichée sous l\'image. Illustrations originales : « Illustration originale — Musée de l\'Humanité ».');

        yield TextField::new('texteAlternatif', 'Texte alternatif')
            ->setRequired(true)
            ->setHelp('Description de l\'image pour les lecteurs d\'écran : formes, couleurs, sujet.');
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Œuvre')
            ->setEntityLabelInPlural('Œuvres')
            ->setPageTitle(Crud::PAGE_INDEX, 'Les œuvres du musée')
            ->setPageTitle(Crud::PAGE_DETAIL, 'La fiche de l’œuvre')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier l’œuvre')
            ->setPageTitle(Crud::PAGE_NEW, 'Ajouter une œuvre')
            ->setSearchFields(['titre', 'resume', 'auteur'])
            ->setDefaultSort(['annee' => 'DESC'])
            ->setPaginatorPageSize(30);
    }
}
