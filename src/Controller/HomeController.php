<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    // 2️⃣ Créer la méthode index
    #[Route('/home', name: 'home_index')]
    public function index(): Response

    {
        return new Response('<h1>Bonjour mes étudiants</h1>');
    }
}