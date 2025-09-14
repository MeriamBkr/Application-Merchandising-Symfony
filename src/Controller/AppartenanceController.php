<?php

namespace App\Controller; 

use App\Entity\Appartenance;
use App\Form\AppartenanceType;
use App\Repository\AppartenanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route; 
use Knp\Component\Pager\PaginatorInterface;


#[Route('user/appartenance')]
class AppartenanceController extends AbstractController
{
    #[Route('/', name: 'app_appartenance_index', methods: ['GET'])]
    public function index(AppartenanceRepository $appartenanceRepository, Request $request, PaginatorInterface $paginator): Response
    {
        $pagination = $paginator->paginate(
            $appartenanceRepository->findAll(), 
            $request->query->getInt('page', 1), /*page number*/
            5 /*limit per page*/
        );
        return $this->render('appartenance/index.html.twig', ['paginations' => $pagination]);
    }

    #[Route('/recherche', name: 'recherche10')]
    public function recherche(Request $request, AppartenanceRepository $appartenanceRepository, PaginatorInterface $paginator)
    {
        $term = $request->query->get('q');  
        
        $appartenances = $appartenanceRepository->rechercherParNom($term);
        $pagination = $paginator->paginate( $appartenances, 
        $request->query->getInt('page', 1), /*page number*/ 
        5 /*limit per page*/
    );

        return $this->render('appartenance/index.html.twig', [
            'paginations' => $pagination,
        ]);
    }

    #[Route('/new', name: 'app_appartenance_new', methods: ['GET', 'POST'])]
    public function new(Request $request, AppartenanceRepository $appartenanceRepository): Response
    {
        $appartenance = new Appartenance();
        $form = $this->createForm(AppartenanceType::class, $appartenance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
          
            $appartenanceRepository->save($appartenance, true);

            $this->addFlash(
                'info',
                'Added successfully!'
            ); 

            return $this->redirectToRoute('app_appartenance_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('appartenance/new.html.twig', [
            'appartenance' => $appartenance,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_appartenance_show', methods: ['GET'])]
    public function show(Appartenance $appartenance): Response
    {
        return $this->render('appartenance/show.html.twig', [
            'appartenance' => $appartenance,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_appartenance_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Appartenance $appartenance, AppartenanceRepository $appartenanceRepository): Response
    {
        $form = $this->createForm(AppartenanceType::class, $appartenance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $appartenanceRepository->save($appartenance, true);

            $this->addFlash(
                'info',
                'Updated successfully!'
            );

            return $this->redirectToRoute('app_appartenance_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('appartenance/edit.html.twig', [
            'appartenance' => $appartenance,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_appartenance_delete', methods: ['POST'])]
    public function delete(Request $request, Appartenance $appartenance, AppartenanceRepository $appartenanceRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$appartenance->getId(), $request->request->get('_token'))) {
            $appartenanceRepository->remove($appartenance, true);
        }

        return $this->redirectToRoute('app_appartenance_index', [], Response::HTTP_SEE_OTHER);
    }
}
