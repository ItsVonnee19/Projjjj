<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\OwnerRepository;
use App\Repository\PetRepository;
use App\Repository\BookingRepository;
use App\Repository\AppointmentRepository;

class AdminController extends AbstractController
{
   #[Route('/admin', name: 'app_admin_dashboard')]
public function index(
    OwnerRepository $ownerRepository,
    PetRepository $petRepository,
    BookingRepository $bookingRepository,
    AppointmentRepository $appointmentRepository
): Response {
    $totalOwners = $ownerRepository->count([]);
    $totalPets = $petRepository->count([]);
    $totalBookings = $bookingRepository->count([]);
    $totalAppointments = $appointmentRepository->count([]);

    return $this->render('admin/index.html.twig', [
        'totalOwners' => $totalOwners,
        'totalPets' => $totalPets,
        'totalBookings' => $totalBookings,
        'totalAppointments' => $totalAppointments,
        'owners' => $ownerRepository->findAll(),
        'pets' => $petRepository->findAll(),
        'bookings' => $bookingRepository->findAll(),
        'appointments' => $appointmentRepository->findAll(),
    ]);
}

}