<?php

namespace App\Controller;

use App\Entity\Attendee;
use App\Entity\Event;
use App\Form\AttendeeType;
use App\Repository\AttendeeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/attendee')]
class AttendeeController extends AbstractController
{
    #[Route('/', name: 'app_attendee_index', methods: ['GET'])]
    public function index(AttendeeRepository $attendeeRepository): Response
    {
        return $this->render('attendee/index.html.twig', [
            'attendees' => $attendeeRepository->findAll(),
        ]);
    }

    #[Route('/register/{id}', name: 'app_attendee_register', methods: ['GET', 'POST'])]
    public function register(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        if ($event->isFull()) {
            $this->addFlash('error', 'Sorry, this event is fully booked!');
            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        if ($event->getStatus() !== 'published') {
            $this->addFlash('error', 'This event is not available for registration.');
            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        $attendee = new Attendee();
        $attendee->setEvent($event);

        $form = $this->createForm(AttendeeType::class, $attendee);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($attendee);
            $entityManager->flush();

            $this->addFlash('success', 'Registration successful! Your ticket number is: ' . $attendee->getTicketNumber());
            return $this->redirectToRoute('app_attendee_show', ['id' => $attendee->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('attendee/register.html.twig', [
            'event' => $event,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_attendee_show', methods: ['GET'])]
    public function show(Attendee $attendee): Response
    {
        return $this->render('attendee/show.html.twig', [
            'attendee' => $attendee,
        ]);
    }

    #[Route('/{id}/cancel', name: 'app_attendee_cancel', methods: ['POST'])]
    public function cancel(Request $request, Attendee $attendee, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('cancel'.$attendee->getId(), $request->getPayload()->getString('_token'))) {
            $attendee->setStatus('cancelled');
            $entityManager->flush();
            $this->addFlash('success', 'Registration cancelled successfully!');
        }

        return $this->redirectToRoute('app_attendee_show', ['id' => $attendee->getId()], Response::HTTP_SEE_OTHER);
    }
}
