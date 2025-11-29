<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class VoitureController extends AbstractController
{
    #[Route('/voiture-home', name: 'voiture_home')]
    public function index(): Response
    {
        return $this->render('voiture/index.html.twig', [
            'controller_name' => 'VoitureController',
        ]);
    }

    #[Route('/voitures', name: 'app_voiture')]
    public function listeVoiture(VoitureRepository $repo): Response
    {
        $voitures = $repo->findAll();
        return $this->render('voiture/listeVoiture.html.twig', [
            'voitures' => $voitures
        ]);
    }

    #[Route('/addVoiture', name: 'add_voiture')]
    public function addVoiture(Request $request, EntityManagerInterface $em): Response
    {
        $voiture = new Voiture();
        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($voiture);
            $em->flush();

            return $this->redirectToRoute('app_voiture');
        }

        return $this->render('voiture/addVoiture.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/updateVoiture/{id}', name: 'update_voiture')]
    public function updateVoiture(Voiture $voiture, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_voiture');
        }

        return $this->render('voiture/addVoiture.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/deleteVoiture/{id}', name: 'delete_voiture')]
    public function deleteVoiture(Voiture $voiture, EntityManagerInterface $em): Response
    {
        $em->remove($voiture);
        $em->flush();

        return $this->redirectToRoute('app_voiture');
    }

    #[Route('/voitures/modele/{id}', name: 'voitures_by_modele')]
    public function voitureParModele(int $id, VoitureRepository $repo): Response
    {
        $voitures = $repo->findByModele($id);
        return $this->render('voiture/listeVoiture.html.twig', ['voitures' => $voitures]);
    }

}
