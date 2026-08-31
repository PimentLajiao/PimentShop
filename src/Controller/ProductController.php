<?php

namespace App\Controller;

use App\Dto\AddToCartData;
use App\Entity\Product;
use App\Form\AddToCartType;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/product', name: 'product_')]
final class ProductController extends AbstractController
{
    #[Route('/{slug}', name: 'details')]
    public function details(#[MapEntity(mapping: ['slug' => 'slug'])] Product $product): Response
    {
        $addToCartForm = $this->createForm(AddToCartType::class, new AddToCartData(), [
            'action' => $this->generateUrl('cart_add', ['id' => $product->getId()]),
        ]);

        return $this->render('product/details.html.twig', [
            'product' => $product,
            'add_to_cart_form' => $addToCartForm,
        ]);
    }
}
