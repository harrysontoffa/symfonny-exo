<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Service\EmailService;
use App\Service\UserService;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    public function __construct(
        private readonly UserService $userService,
        private readonly EmailService $emailService,
        private readonly LoggerInterface $logger,
    ) {}

    #[Route('/register', name: 'app_register')]
    public function register(Request $request): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('icon')->getData();
            $user->setPassword((string) $form->get('plainPassword')->getData());

            $flash = $this->userService->create($user, $file);
            $this->addFlash($flash['type'], $flash['message']);

            if ($flash['type'] === 'success' && $user->getEmail()) {
                try {
                    $html = $this->renderView('email/welcome.html.twig', [
                        'user' => $user,
                    ]);

                    $this->emailService->sendEmail(
                        $user->getEmail(),
                        'Bienvenue sur le site',
                        $html,
                    );
                } catch (TransportExceptionInterface $e) {
                    $this->logger->error('Échec envoi e-mail inscription', [
                        'email' => $user->getEmail(),
                        'exception' => $e,
                    ]);
                }
            }

            return $this->redirectToRoute('app_register');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}
