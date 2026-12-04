<?php

namespace App\Controller\Admin;

use App\Entity\Temoignage;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;

/**
 * Livre d'or : gestion et modération des témoignages des visiteurs.
 *
 * Un témoignage n'est publié sur le site que si « Validé » est coché.
 * L'action « Publier / dépublier » permet de basculer cette validation
 * sans quitter la liste.
 */
#[AdminRoute(path: '/livre-dor', name: 'temoignage')]
class TemoignageCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly RequestStack $requestStack,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return Temoignage::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('pseudo', 'Pseudo')->setRequired(true);

        yield TextareaField::new('message', 'Message')
            ->setRequired(true)
            ->setHelp('Le mot du visiteur, tel qu\'il l\'a écrit.');

        yield DateTimeField::new('date', 'Date')->setRequired(true);

        yield BooleanField::new('valide', 'Publié')
            ->setHelp('Cochez pour publier le témoignage sur le site. Les témoignages non validés restent en attente de modération.');

        yield AssociationField::new('oeuvre', 'Œuvre concernée')
            ->setRequired(false)
            ->setFormTypeOption('choice_label', 'titre')
            ->setHelp('Facultatif : le témoignage peut réagir à une œuvre précise.');
    }

    public function configureActions(Actions $actions): Actions
    {
        // L'action est rendue comme un formulaire POST : la publication d'un
        // témoignage change la donnee, ce n'est pas une simple navigation.
        $basculer = Action::new('basculerPublication', 'Publier / dépublier', 'fa fa-eye')
            ->linkToCrudAction('basculerPublication')
            ->renderAsForm()
            ->askConfirmation('Ce témoignage va changer de statut de publication. Confirmer ?')
            ->asWarningAction();

        return $actions
            ->add(Crud::PAGE_INDEX, $basculer)
            ->add(Crud::PAGE_DETAIL, $basculer);
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Témoignage')
            ->setEntityLabelInPlural('Livre d\'or')
            ->setPageTitle(Crud::PAGE_INDEX, 'Le livre d\'or — modération')
            ->setPageTitle(Crud::PAGE_DETAIL, 'Le témoignage')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modérer le témoignage')
            ->setPageTitle(Crud::PAGE_NEW, 'Ajouter un témoignage')
            ->setSearchFields(['pseudo', 'message'])
            ->setDefaultSort(['date' => 'DESC'])
            ->setPaginatorPageSize(30);
    }

    /**
     * Action personnalisée : publie ou dépublie un témoignage.
     *
     * La route n'accepte que POST : publier un témoignage change la donnée,
     * ce n'est pas une simple navigation.
     */
    #[AdminRoute('/{id}/basculer-publication', name: 'basculer_publication', options: ['methods' => ['POST']])]
    public function basculerPublication(#[MapEntity] Temoignage $temoignage): Response
    {
        $temoignage->setValide(!$temoignage->isValide());
        $this->entityManager->flush();

        $this->requestStack->getCurrentRequest()?->getSession()->getFlashBag()->add(
            'success',
            sprintf(
                'Le témoignage de %s est désormais %s.',
                $temoignage->getPseudo(),
                $temoignage->isValide() ? 'publié' : 'dépublié'
            )
        );

        return $this->redirectToRoute('admin_temoignage_index');
    }
}
