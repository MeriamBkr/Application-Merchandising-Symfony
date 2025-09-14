<?php

namespace App\Controller;

use App\Entity\Societe;
use App\Form\SocieteType;
use App\Repository\SocieteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Knp\Component\Pager\PaginatorInterface;

#[Route('user/societe')]
class SocieteController extends AbstractController
{
    #[Route('/', name: 'app_societe_index', methods: ['GET'])]
    public function index(SocieteRepository $societeRepository, Request $request, PaginatorInterface $paginator): Response
    {
        $pagination = $paginator->paginate(
            $societeRepository->findAll(), 
            $request->query->getInt('page', 1), /*page number*/
            5 /*limit per page*/
        );
        return $this->render('societe/index.html.twig', ['paginations' => $pagination]);
    }

    #[Route('/recherche', name: 'recherche1')]
    public function recherche(Request $request, SocieteRepository $societeRepository, PaginatorInterface $paginator)
    {
        $term = $request->query->get('q'); 
        
        $societes = $societeRepository->rechercherParNom($term);
        $pagination = $paginator->paginate( $societes, 
        $request->query->getInt('page', 1), /*page number*/  
        5 /*limit per page*/
    );

        return $this->render('societe/index.html.twig', [
            'paginations' => $pagination,
        ]);
    }

    #[Route('/new', name: 'app_societe_new', methods: ['GET', 'POST'])]
    public function new(Request $request, SocieteRepository $societeRepository, SluggerInterface $slugger): Response
    {
        $societe = new Societe();
        $form = $this->createForm(SocieteType::class, $societe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $photo = $form->get('photo')->getData();
          
            if ($photo) {
                $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();
                try {
                    $photo->move(
                        $this->getParameter('societe_directory'),
                        $newFilename 
                    );
                } catch (FileException $e) {
                }
                $societe->setPhoto($newFilename);

            }
          
            $societeRepository->save($societe, true);

            $this->addFlash(
                'info',
                'Added successfully!'
            ); 


            return $this->redirectToRoute('app_societe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('societe/new.html.twig', [
            'societe' => $societe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_societe_show', methods: ['GET'])]
    public function show(Societe $societe): Response
    {
        return $this->render('societe/show.html.twig', [
            'societe' => $societe,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_societe_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Societe $societe, SocieteRepository $societeRepository, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(SocieteType::class, $societe);
        $form->handleRequest($request);
        $photoOld= $societe->getPhoto();
        // var_dump($societe->getPhoto());
        // die();
        if ($form->isSubmitted() && $form->isValid()) {
 
            $photo = $form->get('photo')->getData();
          
            if ($photo) {
                $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();
                try {
                    $photo->move(
                        $this->getParameter('societe_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                }
                $societe->setPhoto($newFilename);

            }
            else{
                $societe->setPhoto($photoOld);
            }
            // var_dump($societe->getPhoto());
            // die();
            $societeRepository->save($societe, true);

            $this->addFlash(
                'info',
                'Updated successfully!'
            );


            return $this->redirectToRoute('app_societe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('societe/edit.html.twig', [
            'societe' => $societe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_societe_delete', methods: ['POST'])]
    public function delete(Request $request, Societe $societe, SocieteRepository $societeRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$societe->getId(), $request->request->get('_token'))) {
            $societeRepository->remove($societe, true);
        }

        return $this->redirectToRoute('app_societe_index', [], Response::HTTP_SEE_OTHER);
    }
}
