<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use App\Repository\MovieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/categories')]
#[IsGranted('ROLE_ADMIN')]
class CategoryController extends AbstractController
{
    #[Route('', name: 'app_category_index', methods: ['GET'])]
    public function index(CategoryRepository $categories): Response
    {
        return $this->render('category/index.html.twig', ['categories' => $categories->findBy([], ['name' => 'ASC'])]);
    }

    #[Route('/nouvelle', name: 'app_category_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        return $this->handleForm(new Category(), $request, $em, 'Ajouter une catégorie');
    }

    #[Route('/{id}/modifier', name: 'app_category_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Category $category, Request $request, EntityManagerInterface $em): Response
    {
        return $this->handleForm($category, $request, $em, 'Modifier la catégorie');
    }

    #[Route('/{id}/supprimer', name: 'app_category_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Category $category, Request $request, MovieRepository $movies, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete_category'.$category->getId(), $request->getPayload()->getString('_token'))) {
            if ($movies->count(['category' => $category]) > 0) {
                $this->addFlash('warning', 'Impossible : des films utilisent cette catégorie.');
            } else {
                $em->remove($category);
                $em->flush();
                $this->addFlash('success', 'Catégorie supprimée.');
            }
        }

        return $this->redirectToRoute('app_category_index', [], Response::HTTP_SEE_OTHER);
    }

    private function handleForm(Category $category, Request $request, EntityManagerInterface $em, string $title): Response
    {
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($category);
            $em->flush();
            $this->addFlash('success', 'Catégorie enregistrée.');

            return $this->redirectToRoute('app_category_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('category/form.html.twig', ['form' => $form, 'title' => $title]);
    }
}
