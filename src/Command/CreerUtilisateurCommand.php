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
    name: 'app:creer-utilisateur',
    description: 'Créer un compte gestionnaire ou secrétaire'
)]
class CreerUtilisateurCommand extends Command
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
        $prenom = trim((string) $io->ask('Prénom'));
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
            $io->error('Cette adresse e-mail existe déjà.');
            return Command::FAILURE;
        }

        $role = $io->choice(
            'Choisissez le profil de cet utilisateur',
            [
                'ROLE_GESTIONNAIRE' => 'Gestionnaire',
                'ROLE_SECRETAIRE' => 'Secrétaire',
            ],
            'ROLE_SECRETAIRE'
        );

        $question = new Question('Mot de passe (12 caractères minimum) :');
        $question->setHidden(true);
        $question->setHiddenFallback(false);

        $password = (string) $io->askQuestion($question);

        if (mb_strlen($password) < 12) {
            $io->error('Le mot de passe doit contenir au moins 12 caractères.');
            return Command::FAILURE;
        }

        $utilisateur = new Utilisateur();

        $utilisateur
            ->setNom($nom)
            ->setPrenom($prenom)
            ->setEmail($email)
            ->setRoles([$role])
            ->setActif(true);

        $utilisateur->setPassword(
            $this->passwordHasher->hashPassword($utilisateur, $password)
        );

        $this->entityManager->persist($utilisateur);
        $this->entityManager->flush();

        $io->success(sprintf(
            'Le compte %s a été créé avec succès.',
            $role === 'ROLE_GESTIONNAIRE' ? 'gestionnaire' : 'secrétaire'
        ));

        return Command::SUCCESS;
    }
}
