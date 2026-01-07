<?php

namespace App\Controller;

use App\Entity\DemandeRv;
use App\Enum\StatutDemande;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class SecretaireController extends AbstractController
{
    #[Route('/secretaire/demandes', name: 'secretaire_demandes')]
    #[IsGranted('ROLE_SECRETAIRE')]
    public function index(EntityManagerInterface $em): Response
    {
        $demandes = $em->getRepository(DemandeRv::class)->findAll();

        return $this->render('secretaire/index.html.twig', ['demandes' => $demandes]);
    }

    #[Route('/secretaire/demandes/{id}/valider', name: 'secretaire_valider')]
    #[IsGranted('ROLE_SECRETAIRE')]
    public function valider(DemandeRv $demande, EntityManagerInterface $em): Response
    {
        $demande->setStatut(StatutDemande::VALIDATED);
        $em->flush();

        $this->addFlash('success', 'Demande validée');

        return $this->redirectToRoute('secretaire_demandes');
    }

    #[Route('/secretaire/demandes/{id}/refuser', name: 'secretaire_refuser')]
    #[IsGranted('ROLE_SECRETAIRE')]
    public function refuser(DemandeRv $demande, EntityManagerInterface $em): Response
    {
        $demande->setStatut(StatutDemande::REJECTED);
        $em->flush();

        $this->addFlash('warning', 'Demande refusée');

        return $this->redirectToRoute('secretaire_demandes');
    }
}
