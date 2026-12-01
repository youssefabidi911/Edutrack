<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Etudiant;
use App\Entity\Enseignant;
use App\Entity\Formation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use RuntimeException;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        /*
         * 1. Create or update the Admin account
         */
        $admin = $this->createUser(
            $manager,
            'admin@edutrack.tn',
            'Admin123',
            ['ROLE_ADMIN']
        );

        /*
         * 2. Create or update the Enseignant account
         */
        $enseignantUser = $this->createUser(
            $manager,
            'enseignant@edutrack.tn',
            'Enseignant123',
            ['ROLE_ENSEIGNANT']
        );

        // Find existing teacher profile or create one
        $enseignant = $manager->getRepository(Enseignant::class)
            ->findOneBy(['user' => $enseignantUser]);

        if (!$enseignant) {
            $enseignant = $manager->getRepository(Enseignant::class)
                ->findOneBy(['email' => 'enseignant@edutrack.tn']);
        }

        if (!$enseignant) {
            $enseignant = new Enseignant();

            $enseignant
                ->setNom('Enseignant')
                ->setPrenom('Demo')
                ->setEmail('enseignant@edutrack.tn')
                ->setSpecialite('Informatique');
        }

        $enseignant->setUser($enseignantUser);

        $manager->persist($enseignant);

        /*
         * 3. Create or update the Etudiant account
         */
        $etudiantUser = $this->createUser(
            $manager,
            'etudiant@edutrack.tn',
            'Etudiant123',
            ['ROLE_ETUDIANT']
        );

        // Find an existing formation
        $formation = $manager->getRepository(Formation::class)
            ->findOneBy([]);

        if (!$formation) {
            throw new RuntimeException(
                'No Formation found. Please create at least one Formation before loading fixtures.'
            );
        }

        // Find existing student profile or create one
        $etudiant = $manager->getRepository(Etudiant::class)
            ->findOneBy(['user' => $etudiantUser]);

        if (!$etudiant) {
            $etudiant = $manager->getRepository(Etudiant::class)
                ->findOneBy(['email' => 'etudiant@edutrack.tn']);
        }

        if (!$etudiant) {
            $etudiant = new Etudiant();

            $etudiant
                ->setMatricule('ETU-DEMO-001')
                ->setNom('Etudiant')
                ->setPrenom('Demo')
                ->setEmail('etudiant@edutrack.tn')
                ->setTelephone('20000000')
                ->setDateNaissance(new \DateTime('2005-01-15'))
                ->setAdresse('Sousse, Tunisie')
                ->setDateInscri(new \DateTime())
                ->setFormation($formation);
        }

        $etudiant->setUser($etudiantUser);

        $manager->persist($etudiant);

        /*
         * 4. Save everything
         */
        $manager->flush();
    }

    /**
     * Create or update a User account.
     */
    private function createUser(
        ObjectManager $manager,
        string $email,
        string $plainPassword,
        array $roles
    ): User {
        $user = $manager->getRepository(User::class)
            ->findOneBy(['email' => $email]);

        if (!$user) {
            $user = new User();
            $user->setEmail($email);
        }

        $user->setRoles($roles);

        $hashedPassword = $this->passwordHasher->hashPassword(
            $user,
            $plainPassword
        );

        $user->setPassword($hashedPassword);

        $manager->persist($user);

        return $user;
    }
}
