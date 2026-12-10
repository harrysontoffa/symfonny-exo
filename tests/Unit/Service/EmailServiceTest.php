<?php

namespace App\Tests\Unit\Service;

use App\Entity\User;
use App\Service\EmailService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Twig\Environment;

class EmailServiceTest extends KernelTestCase
{
    public function testWelcomeEmailIsRenderedAndSent(): void
    {
        self::bootKernel();

        $user = (new User())
            ->setEmail('jean@example.test')
            ->setFirstname('Jean')
            ->setLastname('Dupont');

        $html = self::getContainer()->get(Environment::class)->render('email/welcome.html.twig', [
            'user' => $user,
        ]);

        self::getContainer()->get(EmailService::class)->sendEmail($user->getEmail(), 'Bienvenue sur le site', $html);

        self::assertEmailCount(1);
        $email = self::getMailerMessage();
        self::assertEmailAddressContains($email, 'To', 'jean@example.test');
        self::assertEmailAddressContains($email, 'From', 'no-reply@test-mailer.test');
        self::assertEmailHtmlBodyContains($email, 'Bienvenue Jean Dupont');
    }
}
