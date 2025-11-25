<?php

namespace App\Controller\Admin;

use App\Repository\AttendeeRepository;
use App\Repository\CategoryRepository;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractController
{
    #[Route('/', name: 'admin_dashboard')]
    public function index(
        EventRepository $eventRepository,
        CategoryRepository $categoryRepository,
        UserRepository $userRepository,
        AttendeeRepository $attendeeRepository
    ): Response {
        $stats = [
            'total_events' => count($eventRepository->findAll()),
            'published_events' => count($eventRepository->findBy(['status' => 'published'])),
            'total_categories' => count($categoryRepository->findAll()),
            'total_users' => count($userRepository->findAll()),
            'total_attendees' => count($attendeeRepository->findAll()),
            'upcoming_events' => $eventRepository->findUpcomingEvents(5),
        ];

        return $this->render('admin/dashboard/index.html.twig', [
            'stats' => $stats,
        ]);
    }
}
