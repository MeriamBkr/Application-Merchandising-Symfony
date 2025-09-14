<?php

namespace App\Controller;

use App\Entity\PointVente;
use App\Form\PointVenteType;
use App\Repository\PointVenteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;

#[Route('user/point/vente')]
class PointVenteController extends AbstractController  
{
    #[Route('/', name: 'app_point_vente_index', methods: ['GET'])]
    public function index(PointVenteRepository $pointVenteRepository, Request $request, PaginatorInterface $paginator): Response
    {   
        
        $pagination = $paginator->paginate(
            $pointVenteRepository->findAll(), 
            $request->query->getInt('page', 1), /*page number*/
            5 /*limit per page*/
        );
        return $this->render('point_vente/index.html.twig',['paginations' => $pagination]);
    }

    #[Route('/recherche', name: 'recherche2')]
    public function recherche(Request $request, PointVenteRepository $pointVenteRepository, PaginatorInterface $paginator)
    {
        $term = $request->query->get('q');  
        
        $pvs = $pointVenteRepository->rechercherParNom($term); 
        $pagination = $paginator->paginate( $pvs, 
        $request->query->getInt('page', 1), /*page number*/ 
        5 /*limit per page*/
    );

        return $this->render('point_vente/index.html.twig', [
            'paginations' => $pagination,
        ]);
    }

    #[Route('/new', name: 'app_point_vente_new', methods: ['GET', 'POST'])]
    public function new(Request $request, PointVenteRepository $pointVenteRepository): Response
    {
        $pointVente = new PointVente();
        $form = $this->createForm(PointVenteType::class, $pointVente);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $pointVenteRepository->save($pointVente, true);

            $this->addFlash(
                'info',
                'Added successfully!'
            ); 

            return $this->redirectToRoute('app_point_vente_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('point_vente/new.html.twig', [
            'point_vente' => $pointVente,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_point_vente_show', methods: ['GET'])]
    public function show(PointVente $pointVente): Response
    {
        return $this->render('point_vente/show.html.twig', [
            'point_vente' => $pointVente,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_point_vente_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, PointVente $pointVente, PointVenteRepository $pointVenteRepository): Response
    {
        $form = $this->createForm(PointVenteType::class, $pointVente);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $pointVenteRepository->save($pointVente, true);

            $this->addFlash(
                'info',
                'Updated successfully!'
            );

            return $this->redirectToRoute('app_point_vente_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('point_vente/edit.html.twig', [
            'point_vente' => $pointVente,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_point_vente_delete', methods: ['POST'])]
    public function delete(Request $request, PointVente $pointVente, PointVenteRepository $pointVenteRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$pointVente->getId(), $request->request->get('_token'))) {
            $pointVenteRepository->remove($pointVente, true);
        }

        return $this->redirectToRoute('app_point_vente_index', [], Response::HTTP_SEE_OTHER);
    }
}
