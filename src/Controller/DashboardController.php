<?php
// src/Controller/DashboardController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        // Fake data for now (replace with repository queries later)
        $totalTrips       = 25;
        $activeBookings   = 12;
        $totalUsers       = 150;
        $pendingRequests  = 4;
        $unreadMessages   = 3;

        // Example trips overview chart
        $tripsChartLabels = ['Week 1','Week 2','Week 3','Week 4'];
        $tripsChartData   = [5, 12, 9, 14];

        return $this->render('dashboard/index.html.twig', [
            'totalTrips'      => $totalTrips,
            'activeBookings'  => $activeBookings,
            'totalUsers'      => $totalUsers,
            'pendingRequests' => $pendingRequests,
            'unreadMessages'  => $unreadMessages,
            'tripsChartLabels'=> $tripsChartLabels,
            'tripsChartData'  => $tripsChartData,
        ]);
    }
}
