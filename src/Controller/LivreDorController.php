<?php

namespace App\Controller;

use App\Entity\Temoignage;
use App\Form\TemoignageType;
use App\Repository\TemoignageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Le livre d'or : les témoignages publiés et le dépôt d'un nouveau témoignage.
 *
 * Un témoignage déposé n'est jamais publié immédiatement : il entre dans la
 * file de modération, et un administrateur l'ouvre depuis l'administration.
 */
class LivreDorController extends AbstractController
{
    #[Route('/livre-dor', name: 'app_livre_dor', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        TemoignageRepository $temoignages,
        EntityManagerInterface $entityManager
    ): Response {
        $temoignage = new Temoignage();
        $form = $this->createForm(TemoignageType::class, $temoignage);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // La date et le statut sont posés par le musée, jamais par le visiteur.
            $temoignage->setDate(new \DateTimeImmutable());
            $temoignage->setValide(false);

            $entityManager->persist($temoignage);
            $entityManager->flush();

            $this->addFlash(
                'succes',
                'Merci pour votre témoignage. Il a été transmis à la modération du musée : '
                .'il apparaîtra ici dès qu’il aura été relu.'
            );

            // Redirection après envoi : recharger la page ne rejoue pas le dépôt.
            return $this->redirectToRoute('app_livre_dor');
        }

        return $this->render('livre-dor/index.html.twig', [
            'form' => $form->createView(),
            'temoignages' => $temoignages->findValides(),
            'nombre' => $temoignages->countValides(),
        ]);
    }
}
