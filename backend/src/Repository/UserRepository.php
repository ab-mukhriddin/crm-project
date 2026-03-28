<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }


        public function findBySearchField(?string $givenName = null, ?string $email = null, ?string $password = null): array
        {
            if($password){

            }
            return $this->createQueryBuilder('u')
                ->where('u.givenName LIKE :givenName')
                ->orWhere('u.email LIKE :email')
                ->setParameter('givenName', '%'.$givenName.'%')
                ->setParameter('email', $email.'%')
                ->orderBy('u.givenName', 'ASC')
                ->getQuery()
                ->getResult()
                ;


        }

    //    public function findOneBySomeField($value): ?User
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
