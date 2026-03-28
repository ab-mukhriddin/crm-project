<?php

declare(strict_types = 1);


namespace App\Component\User;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class UserManager
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function save(User $user, bool $isFlush = false)
    {
        $this->entityManager->persist($user);

        if($isFlush){
            $this->entityManager->flush();
        }
    }
}
