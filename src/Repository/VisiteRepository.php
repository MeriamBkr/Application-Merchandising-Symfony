<?php

namespace App\Repository;

use App\Entity\Visite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends ServiceEntityRepository<Visite>
 *
 * @method Visite|null find($id, $lockMode = null, $lockVersion = null)
 * @method Visite|null findOneBy(array $criteria, array $orderBy = null)
 * @method Visite[]    findAll()
 * @method Visite[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class VisiteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Visite::class);
    }

    public function rechercherParNom(string $term)
    {
        return $this->createQueryBuilder('p') 
            ->where('p.nom LIKE :term')
            ->orWhere('X.nom LIKE :term')
            ->orWhere('Y.nom LIKE :term')
            ->leftJoin('p.Compagne', 'X')
            ->leftJoin('p.Produit', 'Y')
            ->setParameter('term', '%'.$term.'%')
            ->getQuery()
            ->getResult(); 
    }

    public function save(Visite $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Visite $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return Visite[] Returns an array of Visite objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('v.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Visite
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }


    // public function PV()
    // {
        
    //          return $this->createQueryBuilder('v')
    //             ->select('pv.nom as pointVente')
    //             ->leftJoin('v.Produit', 'p')
    //             ->leftJoin('v.Compagne','c')
    //             ->leftJoin('c.PointVente','pv')
    //             ->groupBy('pointVente')
    //          ->setMaxResults(10000)->getQuery()->getResult();

        
    // } 
   
    public function produitParVisite()
    {
        
             return $this->createQueryBuilder('v')
                ->select('p.nom as produit, count(v) as nb, pv.nom as pointVente')
                ->leftJoin('v.Produit', 'p')
                ->leftJoin('v.Compagne','c')
                ->leftJoin('c.PointVente','pv')
                ->groupBy('produit')
                ->orderBy('p.nom')
             ->setMaxResults(10000)->getQuery()->getResult();
    }

    public function multiPrix()  
    {
        
             return $this->createQueryBuilder('v')
                ->select('p.nom as produit, v.prix as priceProd, v as visite, c.nom as compagne, pv.nom as pointVente')
                ->leftJoin('v.Produit', 'p')
                // ->leftJoin('p.Societe', 's')
                // ->leftJoin('s.User', 'u')
                ->leftJoin('v.Compagne', 'c')
                ->leftJoin('c.PointVente','pv')
                ->orderBy('p.nom')
             ->setMaxResults(10000)->getQuery()->getResult(); 
    }

}
