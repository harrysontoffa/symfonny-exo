<?php
namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\DependencyInjection\Attribute\Autowire;


 class EmailService{
    private readonly Address $adresse;

    public function __construct(
        private readonly MailerInterface $mailer_interface,
        #[Autowire(env: 'default::MAILER_FROM')]
        ?string $adresse = null,
    ) {
        $from = $adresse ?: 'no-reply@test-mailer.test';
        $this->adresse = Address::create($from);
    }

    public function sendEmail(
        string $to,
        string $subject,
        string $html,
        ?string $text = null,
        ?string $replyTo = null,
    ): void{
        $email = (new Email())
            ->from($this->adresse)
            ->to($to)
            ->subject($subject)
            ->html($html)
            ->text($text ?? trim (strip_tags($html)));

            if($replyTo !== null) {
                $email->replyTo($replyTo);
            }
            $this->mailer_interface->send($email);
    }
 }
