<?php

namespace App\Controller;

use App\Entity\Pet;
use App\Form\Pet1Type;
use App\Repository\PetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/pet')]
class PetController extends AbstractController
{
    // ✅ List all pets
    #[Route('/', name: 'app_pet_index', methods: ['GET'])]
    public function index(PetRepository $petRepository): Response
    {
        return $this->render('pet/index.html.twig', [
            'pets' => $petRepository->findAll(),
        ]);
    }

    // ✅ Create new pet
    #[Route('/new', name: 'app_pet_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $pet = new Pet();
        $form = $this->createForm(Pet1Type::class, $pet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($pet);
            $em->flush();

            $this->addFlash('success', 'Pet added successfully!');
            return $this->redirectToRoute('app_pet_index');
        }

        return $this->render('pet/new.html.twig', [
            'form' => $form,
        ]);
    }

    // ✅ Show pet details
    #[Route('/{id}', name: 'app_pet_show', methods: ['GET'])]
    public function show(Pet $pet): Response
    {
        return $this->render('pet/show.html.twig', [
            'pet' => $pet,
        ]);
    }

    // ✅ Edit pet
    #[Route('/{id}/edit', name: 'app_pet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Pet $pet, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(Pet1Type::class, $pet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Pet updated successfully!');
            return $this->redirectToRoute('app_pet_index');
        }

        return $this->render('pet/edit.html.twig', [
            'pet' => $pet,
            'form' => $form,
        ]);
    }

    // ✅ Delete pet
    #[Route('/{id}', name: 'app_pet_delete', methods: ['POST'])]
    public function delete(Request $request, Pet $pet, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $pet->getId(), $request->request->get('_token'))) {
            $em->remove($pet);
            $em->flush();
            $this->addFlash('success', 'Pet deleted successfully!');
        } else {
            $this->addFlash('error', 'Invalid CSRF token. Please try again.');
        }

        return $this->redirectToRoute('app_pet_index');
    }
}
