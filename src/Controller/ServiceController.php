<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ServiceController extends AbstractController
{
   
    #[Route('/service/{name}', name: 'service')]
    public function showService(string $name): Response
    {
       
        return $this->render('service/showService.html.twig', [
            'name' => $name,
        ]);
    }

     #[Route('backHome', name: 'back_to_home')]
    public function goToIndex(): Response
    {
        return $this->redirectToRoute('home_index');
    }
}
