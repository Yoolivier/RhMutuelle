<?php

namespace App\Command;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:creer-admin',
    description: 'Créer le premier compte administrateur'
)]
class CreerAdminCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $io = new SymfonyStyle($input, $output);


        $nom = trim((string) $io->ask('Nom'));
        $prenom = trim((string) $io->ask('Prenom'));
        $email = mb_strtolower(trim((string) $io->ask('Adresse e-mail')));

        if ($nom === '' || $prenom === '' || $email === '') {
            $io->error('Tous les champs sont obligatoires.');
            return Command::FAILURE;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('Adresse e-mail invalide.');
            return Command::FAILURE;
        }

        $existant = $this->entityManager
            ->getRepository(Utilisateur::class)
            ->findOneBy(['email' => $email]);

        if ($existant !== null) {
            $io->error('Cette adresse e-mail existe deja.');
            return Command::FAILURE;
        }

        $question = new Question('Mot de passe (12 caracteres minimum) :');
        $question->setHidden(true);
        $question->setHiddenFallback(false);

        $password = (string) $io->askQuestion($question);

        if (mb_strlen($password) < 12) {
            $io->error('Le mot de passe doit contenir au moins 12 caracteres.');
            return Command::FAILURE;
        }

        $utilisateur = new Utilisateur();
        $utilisateur
            ->setNom($nom)
            ->setPrenom($prenom)
            ->setEmail($email)
            ->setRoles(['ROLE_ADMIN'])
            ->setActif(true);

        $utilisateur->setPassword(
            $this->passwordHasher->hashPassword($utilisateur, $password)
        );

        $this->entityManager->persist($utilisateur);
        $this->entityManager->flush();

        $io->success('Le compte administrateur a ete cree.');

        return Command::SUCCESS;
    }
}
