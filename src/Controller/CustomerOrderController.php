<?php

namespace App\Controller;

use App\Entity\ActivityLog;
use App\Entity\Orders;
use App\Entity\Products;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class CustomerOrderController extends AbstractController
{
    #[Route('/orders/create-from-product/{id}', name: 'app_orders_create_from_product')]
    #[IsGranted('ROLE_USER')]
    public function createFromProduct(
        Products $product,
        EntityManagerInterface $entityManager
    ): Response {
        // Create a new order
        $order = new Orders();
        $order->setProduct($product);
        $order->setQuantity(1);
        $order->setTotalPrice($product->getPrice());
        $order->setStatus('Pending');

        // Save the order
        $entityManager->persist($order);
        $entityManager->flush();

        // Manually create activity log as fallback
        try {
            $currentUser = $this->getUser();
            if ($currentUser instanceof User) {
                $activityLog = new ActivityLog();
                $activityLog->setUser($currentUser);
                $activityLog->setAction('CREATE');
                $activityLog->setEntityType('Orders');
                $activityLog->setEntityId($order->getId());
                
                $roles = $currentUser->getRoles();
                $userRole = 'ROLE_USER';
                if (in_array('ROLE_ADMIN', $roles, true)) {
                    $userRole = 'ROLE_ADMIN';
                } elseif (in_array('ROLE_STAFF', $roles, true)) {
                    $userRole = 'ROLE_STAFF';
                }
                $activityLog->setUserRole($userRole);
                
                $entityManager->persist($activityLog);
                $entityManager->flush();
            }
        } catch (\Exception $e) {
            // Silently fail - don't break order creation
        }

        $this->addFlash('success', '✅ Order placed successfully!');

        // Redirect to customer dashboard or orders list
        return $this->redirectToRoute('app_dashboard');
    }
}
