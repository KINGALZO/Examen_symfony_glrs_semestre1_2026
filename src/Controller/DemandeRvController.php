<?php

namespace App\Controller;

use App\Entity\DemandeRv;
use App\Form\DemandeRvType;
use App\Enum\TypePrestation;
use App\Enum\TypeRv;
use App\Enum\Specialite;
use App\Enum\StatutDemande;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DemandeRvController extends AbstractController
{
    #[Route('/rv/new', name: 'demande_rv_new')]
    #[IsGranted('ROLE_PATIENT')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        /** @var \App\Entity\Patient $user */
        $user = $this->getUser();

        $demande = new DemandeRv();
        $form = $this->createForm(DemandeRvType::class, $demande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $demande->setPatient($user);
            // Normalize values to enums
            $demande->setTypeRv(
                TypeRv::from($form->get('typeRv')->getData())
            );

            $tp = $form->get('typePrestation')->getData();
            $demande->setTypePrestation($tp ? TypePrestation::from($tp) : null);

            $sp = $form->get('specialite')->getData();
            $demande->setSpecialite($sp ? Specialite::from($sp) : null);

            $demande->setStatut(StatutDemande::PENDING);

            $em->persist($demande);
            $em->flush();

            $this->addFlash('success', 'Demande enregistrée');

            return $this->redirectToRoute('demande_rv_new');
        }

        return $this->render('demande_rv/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/profil/mes-rendezvous', name: 'profil_mes_rendezvous')]
    public function listForPatient(EntityManagerInterface $em): Response
    {
        /** @var \App\Entity\Patient $user */
        $user = $this->getUser();
        $demandes = $em->getRepository(DemandeRv::class)->findBy(['patient' => $user]);

        return $this->render('demande_rv/list.html.twig', ['demandes' => $demandes]);
    }
}

