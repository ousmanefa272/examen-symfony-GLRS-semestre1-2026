<?php

namespace App\Controller;

use App\Entity\DemandeRdv;
use App\Form\DemandeRdvType;
use App\Repository\DemandeRdvRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/rdv')]
class DemandeRdvController extends AbstractController
{
    #[Route('/', name: 'rdv_index')]
    public function index(DemandeRdvRepository $demandeRdvRepository): Response
    {
        $demandes = $demandeRdvRepository->findAll();

        return $this->render('rdv/index.html.twig', [
            'demandes' => $demandes,
        ]);
    }

    #[Route('/new', name: 'rdv_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $rdv = new DemandeRdv();
        $form = $this->createForm(DemandeRdvType::class, $rdv);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $rdv->setStatut('En attente'); // statut par défaut
            $em->persist($rdv);
            $em->flush();

            return $this->redirectToRoute('rdv_index');
        }

        return $this->render('rdv/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/valider', name: 'rdv_valider')]
    public function valider(DemandeRdv $rdv, EntityManagerInterface $em): Response
    {
        $rdv->setStatut('Validée');
        $em->flush();

        return $this->redirectToRoute('rdv_index');
    }

    #[Route('/{id}/rejeter', name: 'rdv_rejeter')]
    public function rejeter(DemandeRdv $rdv, EntityManagerInterface $em): Response
    {
        $rdv->setStatut('Annulée');
        $em->flush();

        return $this->redirectToRoute('rdv_index');
    }
}
