<?php

namespace App\Repository;

use App\Entity\MarquePV;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MarquePV>
 *
 * @method MarquePV|null find($id, $lockMode = null, $lockVersion = null)
 * @method MarquePV|null findOneBy(array $criteria, array $orderBy = null)
 * @method MarquePV[]    findAll()
 * @method MarquePV[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MarquePVRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MarquePV::class);
    }

    public function rechercherParNom(string $term)
    {
        return $this->createQueryBuilder('p') 
            ->where('p.nom LIKE :term')
            ->setParameter('term', '%'.$term.'%')
            ->getQuery()
            ->getResult(); 
    }

    public function save(MarquePV $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(MarquePV $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return MarquePV[] Returns an array of MarquePV objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('m.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?MarquePV
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
