<?php

namespace App\Repository;

use App\Entity\GroupeMerchandiser;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GroupeMerchandiser>
 *
 * @method GroupeMerchandiser|null find($id, $lockMode = null, $lockVersion = null)
 * @method GroupeMerchandiser|null findOneBy(array $criteria, array $orderBy = null)
 * @method GroupeMerchandiser[]    findAll()
 * @method GroupeMerchandiser[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GroupeMerchandiserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GroupeMerchandiser::class);
    }

    public function rechercherParNom(string $term)
    {
        return $this->createQueryBuilder('p') 
            ->where('p.nom LIKE :term')
            ->setParameter('term', '%'.$term.'%')
            ->getQuery()
            ->getResult(); 
    }

    public function save(GroupeMerchandiser $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(GroupeMerchandiser $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return GroupeMerchandiser[] Returns an array of GroupeMerchandiser objects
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

//    public function findOneBySomeField($value): ?GroupeMerchandiser
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
