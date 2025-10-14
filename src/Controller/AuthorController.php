<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use App\Repository\AuthorRepository;
use Doctrine\Persistence\ManagerRegistry; // pour createAuthor()
use App\Entity\Author; // pour createAuthor()

use App\Form\AuthorType;
use Symfony\Component\HttpFoundation\Request;

final class AuthorController extends AbstractController
{

    //4 ere question : comment récupérer les auteurs depuis la base de données 
    #[Route('/author', name: 'app_author')]
    public function index(AuthorRepository $repo): Response
    {
         // Récupérer tous les auteurs depuis la base
         $authors = $repo->findAll();

         // Envoyer à la vue Twig
         return $this->render('author/index.html.twig', [
        'authors' => $authors
         ]);
    }

    //5 eme question : comment récupérer un auteur en particulier depuis la base de données

    // 1 ere methode 
    /*#[Route('/createAuthor', name: 'createAuthor')]
     public function createAuthor(ManagerRegistry $doctrine) : Response
     {
        $em  = $doctrine->getManager();
        $author = new Author();
        $author->setUsername('bouthayna');
        $author->setEmail('bouthayna.labidi@esprit.tn');
        $em->persist($author);
        $em->flush();  
        return new Response('Author created with id '.$author->getId());
     }*/


    // 2 eme methode : il affiche dans une tableau 
    #[Route('/createAuthor', name: 'createAuthor')]
    public function createAuthor(ManagerRegistry $doctrine): Response
    {
    $em  = $doctrine->getManager();
    $author = new Author();
    $author->setUsername('Maman');
    $author->setEmail('salwa.labidi@gmail.com');

    $em->persist($author);
    $em->flush();

    // Message flash (optionnel)
    $this->addFlash('success', 'Auteur ajouté avec succès.');

    // Redirection vers la liste
    return $this->redirectToRoute('app_author');
   }


   // 7 eme questione : ajouter
   #[Route('/formulaire', name: 'formulaire')]
     public function formulaire(ManagerRegistry $doctrine , Request $request) : Response
     {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request); // pour recupere les donnes 
        if ($form->isSubmitted() && $form->isValid()) {
            $em = $doctrine->getManager();
            $em->persist($author);
            $em->flush();  

            // message si on remplire formulaire en suite il supprime dans les case mais on 
            //peut supprimer les deux message ca 
            $this->addFlash('success', 'Auteur ajouté avec succès !');

             return $this->redirectToRoute('formulaire'); // redirection pour éviter le re-post

        }
         return $this->render('author/formulaire.html.twig', [
            'form' => $form->createView(),
        ]);
     }


     // questionne 9 : modifier
     #[Route('/author/edit/{id}', name: 'author_edit')]
     public function edit(ManagerRegistry $doctrine, Request $request, Author $author): Response
       {
             // Crée le formulaire pré-rempli avec les données de l'auteur
             $form = $this->createForm(AuthorType::class, $author);
             $form->handleRequest($request);

             if ($form->isSubmitted() && $form->isValid()) {
                 $em = $doctrine->getManager();
                 $em->flush(); // Pas besoin de persist() car l'auteur existe déjà

                $this->addFlash('success', 'Auteur modifié avec succès !');
                return $this->redirectToRoute('app_author'); // Retour à la liste
         }

            return $this->render('author/formulaire.html.twig', [
             'form' => $form->createView(),
        ]);
    }

    // questionne 10: supprimer 
    #[Route('/author/delete/{id}', name: 'author_delete')]
    public function delete(ManagerRegistry $doctrine, Author $author): Response
     {
         $em = $doctrine->getManager();
         $em->remove($author);
         $em->flush();

         $this->addFlash('success', 'Auteur supprimé avec succès !');
        return $this->redirectToRoute('app_author');
     }



}
