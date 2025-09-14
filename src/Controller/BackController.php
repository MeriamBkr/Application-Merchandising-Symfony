<?php

namespace App\Controller;

use App\Repository\AppartenanceRepository;
use App\Repository\CompagneRepository;
use App\Repository\MarqueRepository;
use App\Repository\PointVenteRepository;
use App\Repository\ProduitRepository;
use App\Repository\SocieteRepository;
use App\Repository\SousCategorieRepository;
use App\Repository\UserRepository;
use App\Repository\VisiteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BackController extends AbstractController
{
    #[Route('/stats', name: 'stats')]
    public function statistiques(AppartenanceRepository $appartenanceRepository,MarqueRepository $marRepo, SousCategorieRepository $sousCatRepo, ProduitRepository $prodRepo, PointVenteRepository $pointVenteRepository,  SocieteRepository $societeRepository, CompagneRepository $compagneRepository, UserRepository $userRepository, VisiteRepository $visiteRepository, ): Response
    {
        $produits= $prodRepo->findAll();
        $societes= $societeRepository->findAll();
        $compagnes= $compagneRepository->findAll();

        $produitParVisite= $visiteRepository->produitParVisite();
        $multiPrix= $visiteRepository->multiPrix();

        $appartenance =$appartenanceRepository->findAll();

        $marques = $marRepo->findAll();
        $marNom = [];
        $marColor = [];
        $marCount = [];
        foreach($marques as $marque){
            $marNom[] = $marque->getNom();
            $marColor[] = $marque->getCouleur(); 
            $marCount[] = count($marque->getProduits());
        } 

        $sousCategories = $sousCatRepo->findAll();
        $sousCatNom = [];
        $sousCatColor = [];
        $sousCatCount = [];
        foreach($sousCategories as $sousCategorie){
            $sousCatNom[] = $sousCategorie->getLibelle();
            $sousCatColor[] = $sousCategorie->getCouleur(); 
            $sousCatCount[] = count($sousCategorie->getProduits());
        } 
        
        // $produits = $prodRepo->countByDate();
        // $dates = [];
        // $produitsCount = [];
        // foreach($produits as $produit){
        //     $dates[] = $produit['dateProduits'];
        //     $produitsCount[] = $produit['count'];
        // }
       
        // $usersFemme = $userRepository->findBy(['sex'=>"F"]);
        // $usersHomme = $userRepository->findBy(['sex'=>"H"]); 
        $merchandiserF = $userRepository->countUsersMerchandiser("ROLE_MERCHANDISER", "F");
        $merchandiserH = $userRepository->countUsersMerchandiser("ROLE_MERCHANDISER", "H");
       
      

        return $this->render('marque/stats.html.twig', [
            'marNom' => json_encode($marNom),
            'marColor' => json_encode($marColor),
            'marCount' => json_encode($marCount),

            'sousCatNom' => json_encode($sousCatNom),
            'sousCatColor' => json_encode($sousCatColor),
            'sousCatCount' => json_encode($sousCatCount),
            'point_ventes' => $pointVenteRepository->findAll(), 'produits'=>$produits, 'societes'=>$societes, 'compagnes'=>$compagnes,
            
            'merchandiserF' => count($merchandiserF),'merchandiserH' => count($merchandiserH),
            'produitParVisite' => $produitParVisite,
            'multiPrix' => $multiPrix,
            'appartenance' => $appartenance,

        ]);
        
    }
    
    #[Route('/user', name: 'app_back')]
    public function index(PointVenteRepository $pointVenteRepository, ProduitRepository $produitRepository, SocieteRepository $societeRepository, CompagneRepository $compagneRepository): Response
    {
        $produits= $produitRepository->findAll();
        $societes= $societeRepository->findAll();
        $compagnes= $compagneRepository->findAll();

        

        return $this->render('back/dash.html.twig', [
            'controller_name' => 'BackController', 'point_ventes' => $pointVenteRepository->findAll(),
             'produits'=>$produits, 'societes'=>$societes, 'compagnes'=>$compagnes,
             
        ]);
    }

    #[Route('/signIn', name: 'app_signIn')]
    public function SignInn(): Response
    {
        return $this->render('back/signI.html.twig', [
            'controller_name' => 'BackController',
        ]);
    }

    #[Route('/signUp', name: 'app_signUp')]
    public function SignUpp(): Response
    {
        return $this->render('back/signU.html.twig', [
            'controller_name' => 'BackController',
        ]);
    }

    #[Route('/companies', name: 'app_companies')]
    public function voiComp(): Response
    {
        return $this->render('back/comp.html.twig', [
            'controller_name' => 'BackController',
        ]);
    }

    #[Route('/merchandisers', name: 'app_merchandisers')]
    public function voiMerch(): Response
    {
        return $this->render('back/merch.html.twig', [
            'controller_name' => 'BackController',
        ]);
    }

    #[Route('/products', name: 'app_products')]
    public function voiProd(): Response
    {
        return $this->render('back/product.html.twig', [
            'controller_name' => 'BackController',
        ]);
    }

    #[Route('/pointsale', name: 'app_ps')]
    public function voiPs(): Response
    {
        return $this->render('back/pointS.html.twig', [
            'controller_name' => 'BackController',
        ]);
    }

    #[Route('/profile', name: 'app_profile')]
    public function voiProfile(): Response
    {
        return $this->render('back/profil.html.twig', [
            'controller_name' => 'BackController',
        ]);
    }

    #[Route('/gestioncomptes', name: 'app_gestioncpt')]
    public function voigescpt(): Response
    {
        return $this->render('back/gestioncpt.html.twig', [
            'controller_name' => 'BackController',
        ]);
    }

    #[Route('/UniDash', name: 'app_UniDash')]
    public function UnDash(): Response
    {
        return $this->render('back1/indexU1.html.twig', [
            'controller_name' => 'BackController',
        ]);
    }
}
