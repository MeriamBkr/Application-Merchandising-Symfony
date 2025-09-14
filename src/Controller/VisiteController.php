<?php

namespace App\Controller;

use App\Entity\Visite;
use App\Form\VisiteType;
use App\Repository\VisiteRepository;
use Dompdf\Dompdf;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Dompdf\Options;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[Route('/visite')]
class VisiteController extends AbstractController
{
    #[Route('/', name: 'app_visite_index', methods: ['GET'])]
    public function index(VisiteRepository $visiteRepository, Request $request, PaginatorInterface $paginator): Response
    {   
        // $produitParVisite= $visiteRepository->produitParVisite();

        // $pv= $visiteRepository->PV();
        // var_dump($produitParVisite);
        // die();

        

        // var_dump($multiPrix);  
        // die();

        $pagination = $paginator->paginate(
            $visiteRepository->findAll(), 
            $request->query->getInt('page', 1), /*page number*/
            5 /*limit per page*/
        );

        return $this->render('visite/index.html.twig',['paginations' => $pagination]);
    }

    #[Route('/recherche', name: 'recherche12')]
    public function recherche(Request $request, VisiteRepository $visiteRepository, PaginatorInterface $paginator)
    {
        $term = $request->query->get('q');  
        
        $visits = $visiteRepository->rechercherParNom($term);
        $pagination = $paginator->paginate( $visits, 
        $request->query->getInt('page', 1), /*page number*/ 
        5 /*limit per page*/
    );

        return $this->render('visite/index.html.twig', [
            'paginations' => $pagination,
        ]);
    }

    #[Route('/new', name: 'app_visite_new', methods: ['GET', 'POST'])]
    public function new(Request $request, VisiteRepository $visiteRepository, SluggerInterface $slugger): Response
    {
        $visite = new Visite();
        $form = $this->createForm(VisiteType::class, $visite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) { 




            $photo = $form->get('photo')->getData();
          
            if ($photo) {
                $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();
                try {
                    $photo->move(
                        $this->getParameter('visits_directory'),
                        $newFilename 
                    );
                } catch (FileException $e) {
                }
                $visite->setPhoto($newFilename);

            }
            $compagne=$visite->getCompagne();
            $produit=$visite->getProduit();
            $visiteOld=$visiteRepository->findBy(["Compagne"=>$compagne,'Produit'=>$produit]);
            if(empty($visiteOld)){
                $visite->setOrdre(1);
            }
            elseif(!empty($visiteOld)){
                $visite->setOrdre(count($visiteOld)+1);
            }
            $visite->setDatePrisePhoto(new \DateTime('now'));
            
            // var_dump($visite->getDatePrisePhoto());
            // die();


            $visiteRepository->save($visite, true);

            $this->addFlash(
                'info',
                'Added successfully!' 
            ); 

            return $this->redirectToRoute('app_visite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('visite/new.html.twig', [
            'visite' => $visite,
            'form' => $form,
        ]);

   
            



    }

    #[Route('/{id}', name: 'app_visite_show', methods: ['GET'])]
    public function show(Visite $visite): Response
    {
        return $this->render('visite/show.html.twig', [
            'visite' => $visite,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_visite_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Visite $visite, VisiteRepository $visiteRepository, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(VisiteType::class, $visite);
        $form->handleRequest($request);
        $photoOld= $visite->getPhoto();

        if ($form->isSubmitted() && $form->isValid()) {

            $photo = $form->get('photo')->getData();
          
            if ($photo) {
                $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();
                try {
                    $photo->move(
                        $this->getParameter('visits_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                }
                $visite->setPhoto($newFilename);

            }
            else{
                $visite->setPhoto($photoOld);
            }

            $visiteRepository->save($visite, true);

            $this->addFlash(
                'info',
                'Updated successfully!'
            );

            return $this->redirectToRoute('app_visite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('visite/edit.html.twig', [
            'visite' => $visite,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_visite_delete', methods: ['POST'])]
    public function delete(Request $request, Visite $visite, VisiteRepository $visiteRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$visite->getId(), $request->request->get('_token'))) {
            $visiteRepository->remove($visite, true);
        }

        return $this->redirectToRoute('app_visite_index', [], Response::HTTP_SEE_OTHER);
    }



    #[Route('/listv/{id}', name: 'app_listv', methods: ['GET'])]
    public function listp(VisiteRepository $visiteRepository,$id, Visite $visite)
    {
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');
        $pdfOptions->setIsRemoteEnabled(true);
        $dompdf = new Dompdf($pdfOptions);
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed' => TRUE 
            ]
            ]);
        $dompdf->setHttpContext($context);
        $visite = $visiteRepository->findOneBy(['id'=>$id]);
        $imageUrl = $this->generateUrl('visite_photo', ['id' => $visite->getId()], UrlGeneratorInterface::ABSOLUTE_URL);

        $html = $this->renderView('visite/download.html.twig', [
            'visite' => $visite,
            'imageUrl' => $imageUrl,
            
            // 'title' => 'My PDF document',
            // 'image' => $this->getParameter('app.path.images') . '/logoWebside.png',
        ]);
        // var_dump($imageUrl);
        // die();
        $dompdf->loadHtml($html);  
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("mypdf.pdf", [
            "Attachment" => true
        ]); 
    }

    #[Route('/visitePhoto/{id}', name: 'visite_photo')]
    public function affichePhoto(VisiteRepository $visiteRepository, $id)
    {
        $visite = $visiteRepository->findOneBy(['id'=>$id]);
        $photo = $visite->getPhoto();

        return new Response($photo);
    }




}
