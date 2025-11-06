<?php

namespace App\Controller;

use App\Entity\Products;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OrderFormController extends AbstractController
{
    #[Route('/admin/orders', name: 'app_order_form')]
    public function index(EntityManagerInterface $em): Response
    {
        // Fetch all products and their related orders
        $products = $em->getRepository(Products::class)->findAll();

        return $this->render('order_form/index.html.twig', [
            'products' => $products,
        ]);
    }
}
