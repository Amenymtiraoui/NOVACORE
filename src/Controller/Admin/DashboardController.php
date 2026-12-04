<?php

namespace App\Controller\Admin;

use App\Repository\ExpositionRepository;
use App\Repository\OeuvreRepository;
use App\Repository\SalleRepository;
use App\Repository\TemoignageRepository;
use App\Repository\VisiteRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\ColorScheme;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\ThemeColor;
use EasyCorp\Bundle\EasyAdminBundle\Config\Theme;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tableau de bord de l'administration du musée.
 *
 * La route est créée par EasyAdmin à partir de l'attribut #[AdminDashboard] :
 * /admin (nom de route « admin »), afin que le bandeau du musée puisse y
 * renvoyer directement.
 */
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly SalleRepository $salleRepository,
        private readonly OeuvreRepository $oeuvreRepository,
        private readonly ExpositionRepository $expositionRepository,
        private readonly VisiteRepository $visiteRepository,
        private readonly TemoignageRepository $temoignageRepository,
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'stats' => [
                'oeuvres' => $this->oeuvreRepository->count([]),
                'salles' => $this->salleRepository->count([]),
                'expositions' => $this->expositionRepository->count([]),
                'visites' => $this->visiteRepository->count([]),
                'temoignages' => $this->temoignageRepository->count([]),
                'enAttente' => $this->temoignageRepository->count(['valide' => false]),
                'imaginees' => $this->oeuvreRepository->countByFiltres(['imagine' => true]),
            ],
            'dernieresOeuvres' => $this->oeuvreRepository->findBy([], ['id' => 'DESC'], 8),
            'temoignagesEnAttente' => $this->temoignageRepository->findBy(['valide' => false], ['date' => 'DESC'], 5),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Musée de l\'Humanité — Administration')
            ->setFaviconPath('images/favicon.svg')
            // Le musée est un musée de nuit : l'interface suit le même thème.
            ->setDefaultColorScheme(ColorScheme::DARK)
            ->setTheme(
                Theme::new()
                    ->primaryColor(ThemeColor::Amber)
                    ->radius('10px')
            );
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        yield MenuItem::section('Les œuvres');
        yield MenuItem::linkTo(OeuvreCrudController::class, 'Œuvres', 'fa fa-landmark');
        yield MenuItem::linkTo(SalleCrudController::class, 'Salles', 'fa fa-door-open');
        yield MenuItem::linkTo(ExpositionCrudController::class, 'Expositions', 'fa fa-picture-o');
        yield MenuItem::section('Les parcours');
        yield MenuItem::linkTo(VisiteCrudController::class, 'Visites guidées', 'fa fa-map-signs');
        yield MenuItem::linkTo(EtapeVisiteCrudController::class, 'Étapes de visite', 'fa fa-flag');
        yield MenuItem::section('La parole aux visiteurs');
        yield MenuItem::linkTo(TemoignageCrudController::class, 'Livre d\'or', 'fa fa-comment');
        yield MenuItem::section('L\'équipe');
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fa fa-users');
    }
}
