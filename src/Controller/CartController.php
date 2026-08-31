<?php

namespace App\Controller;

use App\Dto\AddToCartData;
use App\Entity\Product;
use App\Form\AddToCartType;
use App\Form\DeleteFormType;
use App\Form\UpdateCartType;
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
        $items = $cartService->getItems();
        $updateForms = [];
        $removeForms = [];

        foreach ($items as $item) {
            $data = new AddToCartData();
            $data->quantity = $item['quantity'];
            $productId = $item['product']->getId();

            $updateForms[$productId] = $this->createForm(UpdateCartType::class, $data, [
                'action' => $this->generateUrl('cart_update', ['id' => $productId]),
            ])->createView();

            $removeForms[$productId] = $this->createForm(DeleteFormType::class, null, [
                'action' => $this->generateUrl('cart_remove', ['id' => $productId]),
                'csrf_token_id' => 'cart_remove_'.$productId,
            ])->createView();
        }

        return $this->render('cart/index.html.twig', [
            'items' => $items,
            'total' => $cartService->total(),
            'update_forms' => $updateForms,
            'remove_forms' => $removeForms,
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

        return $this->redirectToRoute('product_details', ['slug' => $product->getSlug()]);
    }

    #[Route('/update/{id}', name: 'update', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function update(Product $product, Request $request, CartService $cartService): Response
    {
        $data = new AddToCartData();
        $form = $this->createForm(UpdateCartType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $cartService->updateQuantity($product->getId(), $data->quantity);
            $this->addFlash('success', 'cart.updated');
        }

        return $this->redirectToRoute('cart_index');
    }

    #[Route('/remove/{id}', name: 'remove', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function remove(Product $product, Request $request, CartService $cartService): Response
    {
        $form = $this->createForm(DeleteFormType::class, null, [
            'csrf_token_id' => 'cart_remove_'.$product->getId(),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $cartService->remove($product->getId());
            $this->addFlash('success', 'cart.removed');
        }

        return $this->redirectToRoute('cart_index');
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
