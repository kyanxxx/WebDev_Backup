<?php

namespace App\Controller;

use App\Entity\Orders;
use App\Form\OrderType;
use App\Repository\OrdersRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/orders')]
class OrderController extends AbstractController
{
    #[Route('/', name: 'app_orders_index', methods: ['GET'])]
    public function index(OrdersRepository $ordersRepository): Response
    {
        return $this->render('products/index.html.twig', [
            'orders' => $ordersRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_orders_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $order = new Orders();
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
        $product = $order->getProduct();
        $quantity = $order->getQuantity();

        // 💰 Calculate total price based on product price
        $totalPrice = $product->getPrice() * $quantity;
        $order->setTotalPrice($totalPrice);

        $entityManager->persist($order);
        $entityManager->flush();

        $this->addFlash('success', 'Order created successfully!');
        return $this->redirectToRoute('app_orders_index');
    }


        return $this->render('products/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_orders_show', methods: ['GET'])]
    public function show(Orders $order): Response
    {
        return $this->render('products/show.html.twig', [
            'order' => $order,
        ]);
    }
}
