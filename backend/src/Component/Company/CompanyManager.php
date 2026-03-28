<?php

declare(strict_types = 1);

namespace App\Component\Company;

use App\Entity\Company;
use Doctrine\ORM\EntityManagerInterface;
use Dom\Comment;

class CompanyManager
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function save(Company $company, bool $isFlush = false){

    $this->entityManager->persist($company);

    if($isFlush){
        $this->entityManager->flush();
    }

    }
}
