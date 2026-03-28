<?php

declare(strict_types = 1);


namespace App\Component\Client;

use App\Entity\Client;
use Doctrine\ORM\EntityManagerInterface;

class ClientManager
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function save(Client $client, bool $isFlush = false){
        $this->entityManager->persist($client);

        if($isFlush){
            $this->entityManager->flush();
        }
    }
}
