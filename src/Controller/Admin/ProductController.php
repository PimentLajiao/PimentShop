<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use App\Form\ProductType;
use App\Message\ExportProductsCsvMessage;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/products', name: 'admin_product_')]
#[IsGranted('ROLE_ADMIN')]
final class ProductController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(
        ProductRepository $productRepository,
        #[Autowire('%app.product_csv_export_path%')] string $exportPath,
    ): Response {
        return $this->render('admin/product/index.html.twig', [
            'products' => $productRepository->findAllOrderedByName(),
            'export_available' => is_file($exportPath),
        ]);
    }

    #[Route('/export-csv', name: 'export_csv', methods: ['POST'])]
    public function exportCsv(Request $request, MessageBusInterface $bus): Response
    {
        if ($this->isCsrfTokenValid('admin_product_export_csv', $request->request->get('_token'))) {
            $bus->dispatch(new ExportProductsCsvMessage());
            $this->addFlash('success', 'admin.product.export_queued');
        }

        return $this->redirectToRoute('admin_product_index');
    }

    #[Route('/export-csv/download', name: 'export_csv_download')]
    public function downloadCsvExport(#[Autowire('%app.product_csv_export_path%')] string $exportPath): Response
    {
        if (!is_file($exportPath)) {
            $this->addFlash('danger', 'admin.product.export_not_available');

            return $this->redirectToRoute('admin_product_index');
        }

        return $this->file($exportPath, 'products.csv');
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($product);
            $entityManager->flush();

            $this->addFlash('success', 'admin.product.created');

            return $this->redirectToRoute('admin_product_index');
        }

        return $this->render('admin/product/form.html.twig', [
            'form' => $form,
            'product' => $product,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'])]
    public function edit(Product $product, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'admin.product.updated');

            return $this->redirectToRoute('admin_product_index');
        }

        return $this->render('admin/product/form.html.twig', [
            'form' => $form,
            'product' => $product,
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Product $product, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('admin_product_delete_' . $product->getId(), $request->request->get('_token'))) {
            $entityManager->remove($product);
            $entityManager->flush();

            $this->addFlash('success', 'admin.product.deleted');
        }

        return $this->redirectToRoute('admin_product_index');
    }
}
