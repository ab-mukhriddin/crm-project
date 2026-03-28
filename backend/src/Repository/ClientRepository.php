<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\Client;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Client>
 */
class ClientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Client::class);
    }


    public function findByClientsFiled(?string $givenName = null,
                                       ?string $email = null,
                                       ?string $password = null,
                                       ?string $company = null,
                                       ?array $updatedAT = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->select(
                'c.id',
                'c.givenName',
                'c.email',
                'c.password',
                'cc.name as companyName',
                'c.updatedAt',
                'cc.id as companyId'
            )
            ->leftJoin(join: 'c.company', alias: 'cc');

        if($givenName !== null){
                $qb->andWhere('c.givenName LIKE :givenName')
                   ->setParameter('givenName', '%' . $givenName . '%');
        }

        if($email !== null){
            $qb->andWhere('c.email LIKE :email')
               ->setParameter('email', $email . '%');
        }

        if($password !== null){
            $qb->andWhere('c.password LIKE :password')
               ->setParameter('password', '%' . $password . '%');
        }

        if($company !== null){
            $qb->andWhere('cc.name LIKE :company')
               ->setParameter('company', '%' . $company . '%');
        }

        if($updatedAT !==null){
            $qb->andWhere('c.updatedAt <= :before')
               ->setParameter('before', $updatedAT['before'])
               ->andWhere('c.updatedAt >= :after')
               ->setParameter('after', $updatedAT['after']);
            // $qb->andWhere('c.updatedAt > :strictly_before')
            // ->setParameter('strictly_before', $updatedAT['strictly_before']);
            // $qb->andWhere('c.updatedAt >= :strictly_after')
            //    ->setParameter('strictly_after', $updatedAT['strictly_after']);
        }
            return $qb->getQuery()
                      ->getResult();
    }
    //    /**
    //     * @return Client[] Returns an array of Client objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Client
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
