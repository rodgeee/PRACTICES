<?php

namespace App\Controller;

use App\Entity\Products;
use App\Entity\Stocks;
use App\Form\StocksType;
use App\Repository\ProductsRepository;
use App\Repository\StocksRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/stocks', name: 'admin_stocks_')]
final class StocksController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(StocksRepository $stocksRepository): Response
    {
        return $this->render('stocks/index.html.twig', [
            'stocks' => $stocksRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, ProductsRepository $productsRepository): Response
    {
        $stock = new Stocks();
        $stock->setCreatedAt(new \DateTimeImmutable());
        $stock->setUpdatedAt(new \DateTimeImmutable());
        
        $form = $this->createForm(StocksType::class, $stock);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle product creation or selection
            $selectedProduct = $form->get('Product')->getData();
            $productName = $form->get('productName')->getData();
            
            if ($selectedProduct) {
                // Use existing product
                $product = $selectedProduct;
                
                // Update product fields if provided
                if ($productName) {
                    $product->setName($productName);
                }
                if ($form->get('productColor')->getData()) {
                    $product->setColor($form->get('productColor')->getData());
                }
                if ($form->get('productSize')->getData()) {
                    $product->setSize($form->get('productSize')->getData());
                }
                if ($form->get('productPrice')->getData()) {
                    $product->setPrice($form->get('productPrice')->getData());
                }
                if ($form->get('productDescription')->getData()) {
                    $product->setDescription($form->get('productDescription')->getData());
                }
                if ($form->get('productImage')->getData()) {
                    $product->setImage($form->get('productImage')->getData());
                }
            } elseif ($productName) {
                // Create new product
                $product = new Products();
                $product->setName($productName);
                $product->setColor($form->get('productColor')->getData() ?? '');
                $product->setSize($form->get('productSize')->getData() ?? '');
                $product->setPrice($form->get('productPrice')->getData() ?? '0.00');
                $product->setDescription($form->get('productDescription')->getData() ?? '');
                $product->setImage($form->get('productImage')->getData());
                $entityManager->persist($product);
            } else {
                $this->addFlash('error', 'Please select an existing product or create a new one.');
                return $this->render('stocks/new.html.twig', [
                    'stock' => $stock,
                    'form' => $form,
                ]);
            }
            
            $stock->setProduct($product);
            $entityManager->persist($stock);
            $entityManager->flush();

            $this->addFlash('success', 'Stock entry created successfully.');
            return $this->redirectToRoute('admin_stocks_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('stocks/new.html.twig', [
            'stock' => $stock,
            'form' => $form,
            'products' => $productsRepository->findAll(),
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Stocks $stock): Response
    {
        return $this->render('stocks/show.html.twig', [
            'stock' => $stock,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Stocks $stock, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(StocksType::class, $stock);
        
        // Pre-fill product fields
        if ($stock->getProduct()) {
            $form->get('Product')->setData($stock->getProduct());
            $form->get('productName')->setData($stock->getProduct()->getName());
            $form->get('productColor')->setData($stock->getProduct()->getColor());
            $form->get('productSize')->setData($stock->getProduct()->getSize());
            $form->get('productPrice')->setData($stock->getProduct()->getPrice());
            $form->get('productDescription')->setData($stock->getProduct()->getDescription());
            $form->get('productImage')->setData($stock->getProduct()->getImage());
        }
        
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Update product
            $product = $stock->getProduct();
            if ($product) {
                if ($form->get('productName')->getData()) {
                    $product->setName($form->get('productName')->getData());
                }
                if ($form->get('productColor')->getData()) {
                    $product->setColor($form->get('productColor')->getData());
                }
                if ($form->get('productSize')->getData()) {
                    $product->setSize($form->get('productSize')->getData());
                }
                if ($form->get('productPrice')->getData()) {
                    $product->setPrice($form->get('productPrice')->getData());
                }
                if ($form->get('productDescription')->getData()) {
                    $product->setDescription($form->get('productDescription')->getData());
                }
                if ($form->get('productImage')->getData()) {
                    $product->setImage($form->get('productImage')->getData());
                }
            }
            
            $stock->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->flush();

            $this->addFlash('success', 'Stock entry updated successfully.');
            return $this->redirectToRoute('admin_stocks_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('stocks/edit.html.twig', [
            'stock' => $stock,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Stocks $stock, EntityManagerInterface $entityManager): Response
    {
        $submittedToken = $request->request->get('_token');
        if ($this->isCsrfTokenValid('delete'.$stock->getId(), $submittedToken)) {
            $entityManager->remove($stock);
            $entityManager->flush();
            $this->addFlash('success', 'Stock entry deleted successfully.');
        }

        return $this->redirectToRoute('admin_stocks_index', [], Response::HTTP_SEE_OTHER);
    }
}
