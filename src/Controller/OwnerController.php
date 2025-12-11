<?php

namespace App\Controller;

use App\Entity\Owner;
use App\Form\Owner1Type;
use App\Repository\OwnerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/owner')]
class OwnerController extends AbstractController
{
    // ✅ List all owners
    #[Route('/', name: 'app_owner_index', methods: ['GET'])]
    public function index(OwnerRepository $ownerRepository): Response
    {
        return $this->render('owner/index.html.twig', [
            'owners' => $ownerRepository->findAll(),
        ]);
    }

    // ✅ Create new owner
    #[Route('/new', name: 'app_owner_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $owner = new Owner();
        $form = $this->createForm(Owner1Type::class, $owner);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($owner);
            $em->flush();

            $this->addFlash('success', 'Owner added successfully!');
            return $this->redirectToRoute('app_owner_index');
        }

        return $this->render('owner/new.html.twig', [
            'form' => $form,
        ]);
    }

    // ✅ Show owner details
    #[Route('/{id}', name: 'app_owner_show', methods: ['GET'])]
    public function show(Owner $owner): Response
    {
        return $this->render('owner/show.html.twig', [
            'owner' => $owner,
        ]);
    }

    // ✅ Edit owner
    #[Route('/{id}/edit', name: 'app_owner_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Owner $owner, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(Owner1Type::class, $owner);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Owner updated successfully!');
            return $this->redirectToRoute('app_owner_index');
        }

        return $this->render('owner/edit.html.twig', [
            'owner' => $owner,
            'form' => $form,
        ]);
    }

    // ✅ Delete owner
    #[Route('/{id}', name: 'app_owner_delete', methods: ['POST'])]
    public function delete(Request $request, Owner $owner, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $owner->getId(), $request->request->get('_token'))) {
            $em->remove($owner);
            $em->flush();
            $this->addFlash('success', 'Owner deleted successfully!');
        } else {
            $this->addFlash('error', 'Invalid CSRF token. Please try again.');
        }

        return $this->redirectToRoute('app_owner_index');
    }
}
