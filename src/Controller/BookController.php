<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use App\Repository\BookRepository;
use Doctrine\Persistence\ManagerRegistry; // pour createAuthor()
use App\Entity\Book; // pour createAuthor()
use App\Entity\Author;
use App\Form\BookType;
use Symfony\Component\HttpFoundation\Request;

final class BookController extends AbstractController
{
    #[Route('/book', name: 'app_book')]
    public function index(BookRepository $repo): Response
    {
        $books = $repo->findAll();

        return $this->render('book/index.html.twig', [
        'books' => $books,
        ]);
    }

    #[Route('/add', name: 'book_add')]
    public function addBook(ManagerRegistry $doctrine, Request $request): Response
   {
    $book = new Book();
    $form = $this->createForm(BookType::class, $book);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em = $doctrine->getManager();

        // Initialiser published à true
        //$book->setPublished(true);
         //$book->setPublished(false); // si on ecrire ca il faut que supprime dans BookType
        // Récupérer l’auteur
        $author = $book->getAuthor();
        $author->setNbBooks($author->getNbBooks() + 1);

        // Sauvegarder
        $em->persist($book);
        $em->flush();

        $this->addFlash('success', 'Livre ajouté avec succès !');

        return $this->redirectToRoute('app_book');
    }

    return $this->render('book/formulaireb.html.twig', [
        'form' => $form->createView(),
    ]);
}


#[Route('/affichage', name: 'book_published')]
public function publishedList(BookRepository $bookRepository): Response
{
    //  Récupérer les livres publiés
    $books = $bookRepository->findBy(['published' => true], ['publicationDate' => 'DESC']);

    //  Calculer les compteurs
    $nbPublished = $bookRepository->count(['published' => true]);
    $nbUnpublished = $bookRepository->count(['published' => false]);

    //  Envoyer les données à la vue
    return $this->render('book/formulairebook.html.twig', [
        'books' => $books,
        'nbPublished' => $nbPublished,
        'nbUnpublished' => $nbUnpublished,
    ]);
}

 // Partie C : modifier
     #[Route('/editbook/{id}', name: 'book_edit')]
     public function editbook(ManagerRegistry $doctrine, Request $request, Book $book): Response
       {
             // Crée le formulaire pré-rempli avec les données de l'auteur
             $form = $this->createForm(BookType::class, $book);
             $form->handleRequest($request);

             if ($form->isSubmitted() && $form->isValid()) {
                 $em = $doctrine->getManager();
                 $em->flush(); // Pas besoin de persist() car l'auteur existe déjà

                $this->addFlash('success', 'book modifié avec succès !');
                return $this->redirectToRoute('app_book'); // Retour à la liste
         }

            return $this->render('book/formulaireb.html.twig', [
             'form' => $form->createView(),
        ]);
    }


    // questionne 2 et 3 partie D: supprimer 
    #[Route('/book/delete/{id}', name: 'book_delete')]
    public function deletebook(ManagerRegistry $doctrine, Book $book): Response
     {
         $em = $doctrine->getManager();
         // Récupérer l'auteur avant suppression
         $author = $book->getAuthor();
         $em->remove($book);
         $em->flush();

        // Mettre à jour le nombre de livres de l'auteur
        /*if ($author) {
             $author->setNbBooks($author->getNbBooks() - 1);
             $em->flush();
        }*/

             // Mettre à jour le compteur de l'auteur
    if ($author) {
        $author->setNbBooks($author->getNbBooks() - 1);

        // Supprimer l'auteur si nbBooks = 0
        if ($author->getNbBooks() <= 0) {
            $em->remove($author);
        }

        $em->flush();
    }

         // Supprimer les auteurs dont nbBooks = 0
         $this->deleteAuthorsWithoutBooks($doctrine);

         $this->addFlash('success', 'book supprimé avec succès !');
        return $this->redirectToRoute('app_book');
     }

     private function deleteAuthorsWithoutBooks(ManagerRegistry $doctrine)
     {
       $em = $doctrine->getManager();
       $authors = $em->getRepository(Author::class)->findBy(['nb_books' => 0]);

       foreach ($authors as $author) {
         $em->remove($author);
       }

      $em->flush();
     }

     #[Route('/show/{id}', name: 'book_show')]
     public function showBook(Book $book): Response
     {
        // On envoie le livre à un template pour l'affichage
        return $this->render('book/show.html.twig', [
            'book' => $book,
       ]);
     }


     

}
