<?php
// src/Service/CsvImporter.php
namespace App\Service;

use App\Entity\Infos;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class CsvImporter
{

    public function __construct(private EntityManagerInterface $em, private UserPasswordHasherInterface $ph) {}

    public function import(string $filePath): int
    {
        $handle = fopen($filePath, 'r');
        $headers = fgetcsv($handle, separator: ';', escape: '');
        $count = 0;

        ini_set('auto_detect_line_endings', true);
        while (($row = fgetcsv($handle, separator: ';', escape: '')) !== false) {
            // complète la ligne avec des null si elle a moins de colonnes que l'en-tête
            $row = array_pad($row, count($headers), null);

            $data = array_combine($headers, $row);

            $entity = new User();
            $infos = new Infos();

            $entity->setUsername($data['username']);
            $entity->setEmail($data['email']);
            $entity->setRole([$data['roles']]);
            $plainPassword = $data['password'];
            $hashedPassword = $this->ph->hashPassword($entity, $plainPassword); // on le hash
            $entity->setPassword($hashedPassword);

            $infos->setRank($data['rank']);
            $infos->setVictoire($data['victoire']);
            $infos->setDefaite($data['defaite']);
            $entity->setInfos($infos);

            $this->em->persist($entity);
            $count++;

            if ($count % 100 === 0) {
                $this->em->flush();
                $this->em->clear();
            }
        }

        $this->em->flush();
        fclose($handle);

        return $count;
    }
}
