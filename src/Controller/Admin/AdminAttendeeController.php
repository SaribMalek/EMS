<?php

namespace App\Controller\Admin;

use App\Entity\Attendee;
use App\Repository\AttendeeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/attendees')]
#[IsGranted('ROLE_ADMIN')]
class AdminAttendeeController extends AbstractController
{
    #[Route('/', name: 'admin_attendee_index', methods: ['GET'])]
    public function index(AttendeeRepository $attendeeRepository): Response
    {
        return $this->render('admin/attendee/index.html.twig', [
            'attendees' => $attendeeRepository->findAll(),
        ]);
    }

    #[Route('/{id}', name: 'admin_attendee_show', methods: ['GET'])]
    public function show(Attendee $attendee): Response
    {
        return $this->render('admin/attendee/show.html.twig', [
            'attendee' => $attendee,
        ]);
    }

    #[Route('/{id}/status/{status}', name: 'admin_attendee_status', methods: ['POST'])]
    public function updateStatus(
        Request $request,
        Attendee $attendee,
        string $status,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid('status'.$attendee->getId(), $request->getPayload()->getString('_token'))) {
            $attendee->setStatus($status);
            $entityManager->flush();
            $this->addFlash('success', 'Attendee status updated successfully!');
        }

        return $this->redirectToRoute('admin_attendee_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}', name: 'admin_attendee_delete', methods: ['POST'])]
    public function delete(Request $request, Attendee $attendee, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$attendee->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($attendee);
            $entityManager->flush();
            $this->addFlash('success', 'Attendee deleted successfully!');
        }

        return $this->redirectToRoute('admin_attendee_index', [], Response::HTTP_SEE_OTHER);
    }
}
