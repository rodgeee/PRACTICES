<?php

namespace App\Controller;

use App\Repository\ProductsRepository;
use Doctrine\DBAL\Exception\ConnectionException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LandingpageController extends AbstractController
{
    #[Route('/landingpage', name: 'app_landingpage')]
    public function index(ProductsRepository $productsRepository): Response
    {
        try {
            $products = $productsRepository->findAll();
        } catch (ConnectionException $e) {
            // If database connection fails, show empty products array
            $products = [];
        } catch (\Exception $e) {
            // Catch any other database-related errors
            $products = [];
        }

        return $this->render('landingpage/index.html.twig', [
            'controller_name' => 'LandingpageController',
            'products' => $products,
        ]);
    }
}
