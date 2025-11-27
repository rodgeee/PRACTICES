<?php

namespace App\Controller;

use App\Repository\OrdersRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(Request $request, OrdersRepository $ordersRepository): Response
    {
        $user = $this->getUser();
        $status = $request->query->get('status', 'All');
        $recentOrders = $ordersRepository->findRecent(5, $status);
        
        return $this->render('dashboard/index.html.twig', [
            'user' => $user,
            'recent_orders' => $recentOrders,
            'status' => $status,
        ]);
    }

    #[Route('/admin/dashboard', name: 'legacy_app_dashboard')]
    public function legacyDashboardRedirect(): Response
    {
        return $this->redirectToRoute('app_dashboard', [], Response::HTTP_SEE_OTHER);
    }
}
