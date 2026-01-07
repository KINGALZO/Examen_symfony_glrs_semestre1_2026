<?php

namespace App\DataFixtures;

use App\Entity\DemandeRv;
use App\Entity\Patient;
use App\Enum\StatutDemande;
use App\Enum\TypePrestation;
use App\Enum\TypeRv;
use App\Enum\Specialite;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class PatientFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Création de quelques patients
        $p1 = new Patient();
        $p1->setNom('DIALLO')->setPrenom('Moussa')->setAdresse('12 rue des Fleurs')->setTelephone('0600000001')->setLogin('moussa.d@example.test');
        $p1->setPassword($this->passwordHasher->hashPassword($p1, 'password'));
        $manager->persist($p1);

        $p2 = new Patient();
        $p2->setNom('TOURE')->setPrenom('Awa')->setAdresse('5 avenue du Parc')->setTelephone('0600000002')->setLogin('awa.t@example.test');
        $p2->setPassword($this->passwordHasher->hashPassword($p2, 'password'));
        $manager->persist($p2);

        $p3 = new Patient();
        $p3->setNom('KONE')->setPrenom('Ibrahim')->setAdresse('3 place Centrale')->setTelephone('0600000003')->setLogin('ibrahim.k@example.test');
        $p3->setPassword($this->passwordHasher->hashPassword($p3, 'password'));
        $manager->persist($p3);

        // Compte secrétaire
        $secretaire = new Patient();
        $secretaire->setNom('SECRETAIRE')->setPrenom('Admin')->setLogin('secretaire@example.test');
        $secretaire->setPassword($this->passwordHasher->hashPassword($secretaire, 'secretairepass'));
        $secretaire->setRoles(['ROLE_SECRETAIRE']);
        $manager->persist($secretaire);

        // Ajout de quelques demandes pour démonstration
        $d1 = new DemandeRv();
        $d1->setPatient($p1);
        $d1->setDate(new \DateTime('+3 days'));
        $d1->setTypeRv(TypeRv::PRESTATION);
        $d1->setTypePrestation(TypePrestation::ANALYSE);
        $d1->setSpecialite(null);
        $d1->setStatut(StatutDemande::PENDING);
        $manager->persist($d1);

        $d2 = new DemandeRv();
        $d2->setPatient($p2);
        $d2->setDate(new \DateTime('+1 week'));
        $d2->setTypeRv(TypeRv::CONSULTATION);
        $d2->setTypePrestation(null);
        $d2->setSpecialite(Specialite::OPHTALMOLOGISTE);
        $d2->setStatut(StatutDemande::VALIDATED);
        $manager->persist($d2);

        $manager->flush();
    }
}
