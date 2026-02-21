<?php

namespace App\Controller;

use App\Repository\ActivityLogRepository;
use App\Repository\OrdersRepository;
use App\Repository\ProductsRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\ExpressionLanguage\Expression;

final class DASHBOARDController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'app_dashboard')]
    #[IsGranted(new Expression("is_granted('ROLE_ADMIN') or is_granted('ROLE_STAFF')"))]
    public function index(
        UserRepository $userRepository,
        ProductsRepository $productsRepository,
        OrdersRepository $ordersRepository,
        ActivityLogRepository $activityLogRepository
    ): Response {
        $stats = [];
        $recentActivities = [];

        // Only calculate stats for admins
        if ($this->isGranted('ROLE_ADMIN')) {
            // Total users (all users)
            $stats['totalUsers'] = $userRepository->count([]);
            
            // Total staff (users with ROLE_STAFF, excluding admins)
            // Get all users and filter in PHP since roles are stored as JSON array
            $allUsers = $userRepository->findAll();
            $staffCount = 0;
            foreach ($allUsers as $user) {
                $roles = $user->getRoles();
                if (in_array('ROLE_STAFF', $roles, true) && !in_array('ROLE_ADMIN', $roles, true)) {
                    $staffCount++;
                }
            }
            $stats['totalStaff'] = $staffCount;
            
            // Total products
            $stats['totalProducts'] = $productsRepository->count([]);
            
            // Total orders
            $stats['totalOrders'] = $ordersRepository->count([]);
            
            // Total records (products + orders)
            $stats['totalRecords'] = $stats['totalProducts'] + $stats['totalOrders'];
            
            // Recent activities (last 10)
            $recentActivities = $activityLogRepository->findRecent(10);
        }

        return $this->render('dashboard/index.html.twig', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
        ]);
    }
}
