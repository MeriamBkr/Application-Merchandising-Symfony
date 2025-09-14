<?php

namespace App\Controller;

use App\Entity\MarquePV;
use App\Form\MarquePVType;
use App\Repository\MarquePVRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Knp\Component\Pager\PaginatorInterface;

#[Route('user/marque/p/v')]
class MarquePVController extends AbstractController
{
    #[Route('/', name: 'app_marque_p_v_index', methods: ['GET'])]
    public function index(MarquePVRepository $marquePVRepository, Request $request, PaginatorInterface $paginator): Response
    {
        $pagination = $paginator->paginate(
            $marquePVRepository->findAll(), 
            $request->query->getInt('page', 1), /*page number*/
            5 /*limit per page*/
        );
        return $this->render('marque_pv/index.html.twig',['paginations' => $pagination]);
    }

    #[Route('/recherche', name: 'recherche3')]
    public function recherche(Request $request, MarquePVRepository $marquePVRepository, PaginatorInterface $paginator)
    {
        $term = $request->query->get('q');  
        
        $mPVs = $marquePVRepository->rechercherParNom($term);
        $pagination = $paginator->paginate( $mPVs, 
        $request->query->getInt('page', 1), /*page number*/ 
        5 /*limit per page*/
    );

        return $this->render('marque_pv/index.html.twig', [
            'paginations' => $pagination,
        ]);
    }

    #[Route('/new', name: 'app_marque_p_v_new', methods: ['GET', 'POST'])]
    public function new(Request $request, MarquePVRepository $marquePVRepository, SluggerInterface $slugger): Response
    {
        $marquePV = new MarquePV();
        $form = $this->createForm(MarquePVType::class, $marquePV);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $photo = $form->get('photo')->getData();
          
            if ($photo) {
                $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();
                try {
                    $photo->move(
                        $this->getParameter('marquePV_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                }
                $marquePV->setPhoto($newFilename);

            }


            $marquePVRepository->save($marquePV, true);

            $this->addFlash(
                'info',
                'Added successfully!'
            ); 

            return $this->redirectToRoute('app_marque_p_v_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('marque_pv/new.html.twig', [
            'marque_p_v' => $marquePV,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_marque_p_v_show', methods: ['GET'])]
    public function show(MarquePV $marquePV): Response
    {
        return $this->render('marque_pv/show.html.twig', [
            'marque_p_v' => $marquePV,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_marque_p_v_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, MarquePV $marquePV, MarquePVRepository $marquePVRepository, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(MarquePVType::class, $marquePV);
        $form->handleRequest($request);
        $photoOld= $marquePV->getPhoto();
        if ($form->isSubmitted() && $form->isValid()) {


            $photo = $form->get('photo')->getData();
          
            if ($photo) {
                $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();
                try {
                    $photo->move(
                        $this->getParameter('marquePV_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                }
                $marquePV->setPhoto($newFilename);

            }
            else{
                $marquePV->setPhoto($photoOld);
            } 


            $marquePVRepository->save($marquePV, true);

            $this->addFlash(
                'info',
                'Updated successfully!'
            );

            return $this->redirectToRoute('app_marque_p_v_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('marque_pv/edit.html.twig', [
            'marque_p_v' => $marquePV,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_marque_p_v_delete', methods: ['POST'])]
    public function delete(Request $request, MarquePV $marquePV, MarquePVRepository $marquePVRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$marquePV->getId(), $request->request->get('_token'))) {
            $marquePVRepository->remove($marquePV, true);
        }

        return $this->redirectToRoute('app_marque_p_v_index', [], Response::HTTP_SEE_OTHER);
    }
}
