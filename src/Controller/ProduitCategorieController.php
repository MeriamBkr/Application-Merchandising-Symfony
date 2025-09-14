<?php

namespace App\Controller;

use App\Entity\ProduitCategorie;
use App\Form\ProduitCategorieType;
use App\Repository\ProduitCategorieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;


#[Route('user/produit/categorie')] 
class ProduitCategorieController extends AbstractController
{
    #[Route('/', name: 'app_produit_categorie_index', methods: ['GET'])]
    public function index(ProduitCategorieRepository $produitCategorieRepository, Request $request, PaginatorInterface $paginator): Response
    {
        $pagination = $paginator->paginate(
            $produitCategorieRepository->findAll(), 
            $request->query->getInt('page', 1), /*page number*/
            5 /*limit per page*/
        );
        return $this->render('produit_categorie/index.html.twig',['paginations' => $pagination]);
    }

    #[Route('/recherche', name: 'recherche7')]
    public function recherche(Request $request, ProduitCategorieRepository $produitCategorieRepository, PaginatorInterface $paginator)
    {
        $term = $request->query->get('q');  
        
        $prCat = $produitCategorieRepository->rechercherParNom($term);
        $pagination = $paginator->paginate( $prCat, 
        $request->query->getInt('page', 1), /*page number*/ 
        5 /*limit per page*/
    );

        return $this->render('produit_categorie/index.html.twig', [
            'paginations' => $pagination,
        ]);
    }

    #[Route('/new', name: 'app_produit_categorie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, ProduitCategorieRepository $produitCategorieRepository): Response
    {
        $produitCategorie = new ProduitCategorie();
        $form = $this->createForm(ProduitCategorieType::class, $produitCategorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $produitCategorieRepository->save($produitCategorie, true);

            $this->addFlash(
                'info',
                'Added successfully!'
            ); 

            return $this->redirectToRoute('app_produit_categorie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('produit_categorie/new.html.twig', [
            'produit_categorie' => $produitCategorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_produit_categorie_show', methods: ['GET'])]
    public function show(ProduitCategorie $produitCategorie): Response
    {
        return $this->render('produit_categorie/show.html.twig', [
            'produit_categorie' => $produitCategorie,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_produit_categorie_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ProduitCategorie $produitCategorie, ProduitCategorieRepository $produitCategorieRepository): Response
    {
        $form = $this->createForm(ProduitCategorieType::class, $produitCategorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $produitCategorieRepository->save($produitCategorie, true);

            $this->addFlash(
                'info',
                'Updated successfully!'
            );

            return $this->redirectToRoute('app_produit_categorie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('produit_categorie/edit.html.twig', [
            'produit_categorie' => $produitCategorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_produit_categorie_delete', methods: ['POST'])]
    public function delete(Request $request, ProduitCategorie $produitCategorie, ProduitCategorieRepository $produitCategorieRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$produitCategorie->getId(), $request->request->get('_token'))) {
            $produitCategorieRepository->remove($produitCategorie, true);
        }

        return $this->redirectToRoute('app_produit_categorie_index', [], Response::HTTP_SEE_OTHER);
    }
}
