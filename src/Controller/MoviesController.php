<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

final class MoviesController extends AbstractController
{
    /* // Вывод json'a на страницу
    #[Route('/movies/{name}', name: 'movies', defaults:['name' => null], methods:['GET', 'HEAD'])]
    public function index($name): JsonResponse
    {
        // выведет на страницу этот объект json
        return $this->json([
            'message' => $name,
            'path' => 'src/Controller/MoviesController.php',
        ]);
    }
    */

    /* Вывод twig-шаблона на страницу */
    #[Route('/movies', name: 'movies')]
    public function index(): Response
    {        
        $movies = ["Avengers: Endgame", "Inception", "Loki", "Black Widow"];

        // return $this->render('index.html.twig', ['title' => 'Avengers: Endgame']);
        return $this->render('index.html.twig', array(
            'movies' => $movies
        ));
    }
}
