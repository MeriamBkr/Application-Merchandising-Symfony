<?php

namespace App\Controller;

use App\Entity\GroupeMerchandiser;
use App\Form\GroupeMerchandiserType;
use App\Repository\GroupeMerchandiserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route; 
use Knp\Component\Pager\PaginatorInterface;


#[Route('user/groupe/merchandiser')]
class GroupeMerchandiserController extends AbstractController
{
    #[Route('/', name: 'app_groupe_merchandiser_index', methods: ['GET'])]
    public function index(GroupeMerchandiserRepository $groupeMerchandiserRepository, Request $request, PaginatorInterface $paginator): Response
    {
        $pagination = $paginator->paginate(
            $groupeMerchandiserRepository->findAll(), 
            $request->query->getInt('page', 1), /*page number*/
            5 /*limit per page*/
        );
        return $this->render('groupe_merchandiser/index.html.twig', ['paginations' => $pagination]);
    } 

    #[Route('/recherche', name: 'recherche8')]
    public function recherche(Request $request, GroupeMerchandiserRepository $groupeMerchandiserRepository, PaginatorInterface $paginator)
    {
        $term = $request->query->get('q');  
        
        $groups = $groupeMerchandiserRepository->rechercherParNom($term);
        $pagination = $paginator->paginate( $groups, 
        $request->query->getInt('page', 1), /*page number*/ 
        5 /*limit per page*/
    );

        return $this->render('groupe_merchandiser/index.html.twig', [
            'paginations' => $pagination,
        ]);
    }

    #[Route('/new', name: 'app_groupe_merchandiser_new', methods: ['GET', 'POST'])]
    public function new(Request $request, GroupeMerchandiserRepository $groupeMerchandiserRepository): Response
    {
        $groupeMerchandiser = new GroupeMerchandiser();
        $form = $this->createForm(GroupeMerchandiserType::class, $groupeMerchandiser);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $groupeMerchandiserRepository->save($groupeMerchandiser, true);

            $this->addFlash(
                'info',
                'Added successfully!'
            ); 

            return $this->redirectToRoute('app_groupe_merchandiser_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('groupe_merchandiser/new.html.twig', [
            'groupe_merchandiser' => $groupeMerchandiser,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_groupe_merchandiser_show', methods: ['GET'])]
    public function show(GroupeMerchandiser $groupeMerchandiser): Response
    {
        return $this->render('groupe_merchandiser/show.html.twig', [
            'groupe_merchandiser' => $groupeMerchandiser,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_groupe_merchandiser_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, GroupeMerchandiser $groupeMerchandiser, GroupeMerchandiserRepository $groupeMerchandiserRepository): Response
    {
        $form = $this->createForm(GroupeMerchandiserType::class, $groupeMerchandiser);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $groupeMerchandiserRepository->save($groupeMerchandiser, true);

            $this->addFlash(
                'info',
                'Updated successfully!'
            );

            return $this->redirectToRoute('app_groupe_merchandiser_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('groupe_merchandiser/edit.html.twig', [
            'groupe_merchandiser' => $groupeMerchandiser,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_groupe_merchandiser_delete', methods: ['POST'])]
    public function delete(Request $request, GroupeMerchandiser $groupeMerchandiser, GroupeMerchandiserRepository $groupeMerchandiserRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$groupeMerchandiser->getId(), $request->request->get('_token'))) {
            $groupeMerchandiserRepository->remove($groupeMerchandiser, true);
        }

        return $this->redirectToRoute('app_groupe_merchandiser_index', [], Response::HTTP_SEE_OTHER);
    }
}
