<?php

namespace App\Repository;

use App\Entity\GroupeMerch;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GroupeMerch>
 *
 * @method GroupeMerch|null find($id, $lockMode = null, $lockVersion = null)
 * @method GroupeMerch|null findOneBy(array $criteria, array $orderBy = null)
 * @method GroupeMerch[]    findAll()
 * @method GroupeMerch[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GroupeMerchRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GroupeMerch::class);
    }

    public function rechercherParNom(string $term)
    {
        return $this->createQueryBuilder('p') 
            ->where('p.nom LIKE :term')
            ->setParameter('term', '%'.$term.'%')
            ->getQuery()
            ->getResult(); 
    }

    public function save(GroupeMerch $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(GroupeMerch $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return GroupeMerch[] Returns an array of GroupeMerch objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('g.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?GroupeMerch
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
