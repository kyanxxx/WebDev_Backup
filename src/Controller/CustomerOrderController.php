<?php

namespace App\Controller;

use App\Entity\Orders;
use App\Entity\Products;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CustomerOrderController extends AbstractController
{
    #[Route('/orders/create-from-product/{id}', name: 'app_orders_create_from_product')]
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

        $this->addFlash('success', '✅ Order placed successfully!');

        // Redirect to customer dashboard or orders list
        return $this->redirectToRoute('app_dashboard');
    }
}
