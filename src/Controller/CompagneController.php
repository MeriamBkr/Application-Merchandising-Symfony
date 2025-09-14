<?php

namespace App\Controller;

use App\Entity\Compagne;
use App\Form\CompagneType;
use App\Repository\CompagneRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;


#[Route('user/compagne')]
class CompagneController extends AbstractController 
{
    #[Route('/', name: 'app_compagne_index', methods: ['GET'])]
    public function index(CompagneRepository $compagneRepository, Request $request, PaginatorInterface $paginator): Response
    {
        $pagination = $paginator->paginate(
            $compagneRepository->findAll(), 
            $request->query->getInt('page', 1), /*page number*/
            5 /*limit per page*/
        );
        return $this->render('compagne/index.html.twig',['paginations' => $pagination]);
    }

    #[Route('/recherche', name: 'recherche11')]
    public function recherche(Request $request, CompagneRepository $compagneRepository, PaginatorInterface $paginator)
    {
        $term = $request->query->get('q');  
        
        $compagnes = $compagneRepository->rechercherParNom($term);
        $pagination = $paginator->paginate( $compagnes, 
        $request->query->getInt('page', 1), /*page number*/ 
        5 /*limit per page*/
    );

        return $this->render('compagne/index.html.twig', [
            'paginations' => $pagination,
        ]);
    }

    #[Route('/new', name: 'app_compagne_new', methods: ['GET', 'POST'])]
    public function new(Request $request, CompagneRepository $compagneRepository): Response
    {
        $compagne = new Compagne();
        $form = $this->createForm(CompagneType::class, $compagne);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $compagneRepository->save($compagne, true);

            $this->addFlash(
                'info',
                'Added successfully!'
            ); 

            return $this->redirectToRoute('app_compagne_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('compagne/new.html.twig', [
            'compagne' => $compagne,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_compagne_show', methods: ['GET'])]
    public function show(Compagne $compagne): Response
    {
        return $this->render('compagne/show.html.twig', [
            'compagne' => $compagne,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_compagne_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Compagne $compagne, CompagneRepository $compagneRepository): Response
    {
        $form = $this->createForm(CompagneType::class, $compagne);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $compagneRepository->save($compagne, true);

            $this->addFlash(
                'info',
                'Updated successfully!'
            );

            return $this->redirectToRoute('app_compagne_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('compagne/edit.html.twig', [
            'compagne' => $compagne,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_compagne_delete', methods: ['POST'])]
    public function delete(Request $request, Compagne $compagne, CompagneRepository $compagneRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$compagne->getId(), $request->request->get('_token'))) {
            $compagneRepository->remove($compagne, true);
        }

        return $this->redirectToRoute('app_compagne_index', [], Response::HTTP_SEE_OTHER);
    }
}
