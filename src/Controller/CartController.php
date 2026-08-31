<?php

namespace App\Controller;

use App\Dto\AddToCartData;
use App\Entity\Product;
use App\Form\AddToCartType;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cart', name: 'cart_')]
final class CartController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(CartService $cartService): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $cartService->getItems(),
            'total' => $cartService->total(),
        ]);
    }

    #[Route('/add/{id}', name: 'add', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function add(Product $product, Request $request, CartService $cartService): Response
    {
        $data = new AddToCartData();
        $form = $this->createForm(AddToCartType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $cartService->add($product->getId(), $data->quantity);
            $this->addFlash('success', 'cart.added');
        }

        return $this->redirectToRoute('product_details', ['id' => $product->getId()]);
    }

    #[Route('/clear', name: 'clear', methods: ['POST'])]
    public function clear(Request $request, CartService $cartService): Response
    {
        if ($this->isCsrfTokenValid('cart_clear', $request->request->get('_token'))) {
            $cartService->clear();
            $this->addFlash('success', 'cart.cleared');
        }

        return $this->redirectToRoute('cart_index');
    }
}
