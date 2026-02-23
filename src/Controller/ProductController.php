<?php

namespace App\Controller;

use App\Form\ProductType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use App\Repository\ProductRepository;

use App\Entity\Product;

class ProductController extends AbstractController
{   
    
    #[Route('/product', name: 'app_product_index')]
    public function index(Request $request, ProductRepository $productRepository): Response
    {
        // Capturem el terme de cerca de la URL (per exemple: /product?q=bicicleta)
        $query = $request->query->get('q');

        if ($query) {
            // Si hi ha una cerca, utilitzem el QueryBuilder per buscar productes 
            // que continguin aquesta paraula al títol, ignorant majúscules/minúscules (LIKE)
            $products = $productRepository->createQueryBuilder('p')
                ->where('p.title LIKE :query')
                ->setParameter('query', '%' . $query . '%')
                ->orderBy('p.createdAt', 'DESC')
                ->getQuery()
                ->getResult();
        } else {
            // Si no hi ha cerca, mostrem tots els productes com fèiem abans
            $products = $productRepository->findBy([], ['createdAt' => 'DESC']);
        }

        // Passem els productes i també la paraula cercada a la vista
        return $this->render('product/index.html.twig', [
            'products' => $products,
            'searchQuery' => $query,
        ]);
    }

    #[Route('/product/new', name: 'app_product_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        // 1Verifiquem que l'usuari hagi iniciat sessió. Si no, l'enviem al login.
        if (!$this->getUser()) {
            $this->addFlash('danger', 'Has d\'iniciar sessió per publicar un producte.');
            return $this->redirectToRoute('app_login');
        }

        // Creem un producte buit i el vinculem al formulari
        $product = new \App\Entity\Product();
        $form = $this->createForm(ProductType::class, $product);
        
        // Demanem al formulari que processi les dades si l'usuari ha fet clic a "Submit"
        $form->handleRequest($request);

        // Si el formulari s'ha enviat i totes les dades són vàlides...
        if ($form->isSubmitted() && $form->isValid()) {
            
            // Assignem automàticament l'usuari loguejat com a propietari
            $product->setOwner($this->getUser());
            
            // Assignem la data i hora actuals utilitzant l'objecte DateTime normal
            $product->setCreatedAt(new \DateTime());

            // Guardem el nou producte a la base de dades
            $entityManager->persist($product);
            $entityManager->flush();

            // Mostrem un missatge d'èxit
            $this->addFlash('success', 'El teu producte s\'ha publicat correctament! 🎉');

            // Redirigim l'usuari al catàleg per veure el seu nou producte
            return $this->redirectToRoute('app_product_index');
        }

        // Si és la primera vegada que entra (o hi ha errors), li mostrem la vista del formulari
        return $this->render('product/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/my-products', name: 'app_product_my_index')]
    public function myProducts(\App\Repository\ProductRepository $productRepository): Response
    {
        // Verifiquem que l'usuari estigui loguejat
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        // Busquem només els productes on el propietari (owner) sigui l'usuari actual
        $products = $productRepository->findBy(
            ['owner' => $this->getUser()], 
            ['createdAt' => 'DESC'] // Els ordenem del més nou al més vell
        );

        return $this->render('product/my_products.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/product/{id}', name: 'app_product_show')]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/product/{id}/edit', name: 'app_product_edit')]
    public function edit(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        // Verifiquem que l'usuari estigui loguejat i sigui el propietari real del producte!
        if (!$this->getUser() || $this->getUser() !== $product->getOwner()) {
            $this->addFlash('danger', 'No tens permís per editar aquest producte. 🚫');
            return $this->redirectToRoute('app_product_index');
        }

        // Reutilitzem el mateix formulari que vam fer servir per crear, però li passem l'objecte existent
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        // Si l'usuari ha enviat canvis i són vàlids...
        if ($form->isSubmitted() && $form->isValid()) {
            // Com que el producte ja existeix, Doctrine ja el té controlat. Només cal fer 'flush'
            $entityManager->flush();

            $this->addFlash('success', 'Producte actualitzat correctament! ✏️');
            return $this->redirectToRoute('app_product_my_index');
        }

        // MOstrem la vista amb el formulari ple amb les dades actuals
        return $this->render('product/edit.html.twig', [
            'product' => $product,
            'form' => $form->createView(),
        ]);
    }

    // La ruta de borrar només accepta peticions POST per evitar que algú esborri coses només visitant un enllaç
    #[Route('/product/{id}/delete', name: 'app_product_delete', methods: ['POST'])]
    public function delete(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        // Verifiquem permisos una altra vegada
        if ($this->getUser() && $this->getUser() === $product->getOwner()) {
            
            // Validem el token CSRF de seguretat ocult al botó per evitar atacs maliciosos
            if ($this->isCsrfTokenValid('delete'.$product->getId(), $request->request->get('_token'))) {
                // 3. Donem l'ordre d'esborrar a Doctrine i desem els canvis
                $entityManager->remove($product);
                $entityManager->flush();
                
                $this->addFlash('success', 'L\'anunci s\'ha esborrat per sempre. 🗑️');
            }
        }

        return $this->redirectToRoute('app_product_my_index');
    }
}
