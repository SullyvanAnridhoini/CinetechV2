<?php

namespace App\Controller;

use App\Entity\WatchlistItem;
use App\Form\WatchlistItemType;
use App\Repository\WatchlistItemRepository;
use App\Service\WatchlistStats;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/watchlist')]
#[IsGranted('ROLE_USER')]
class WatchlistController extends AbstractController
{
    #[Route('', name: 'app_watchlist_index', methods: ['GET'])]
    public function index(Request $request, WatchlistItemRepository $repository, WatchlistStats $stats): Response
    {
        $status = $request->query->getString('status');
        $status = in_array($status, WatchlistItem::STATUSES, true) ? $status : null;
        $all = $repository->findForUser($this->getUser());

        return $this->render('watchlist/index.html.twig', [
            'items' => null === $status ? $all : $repository->findForUser($this->getUser(), $status),
            'completion' => $stats->completionRate($all),
        ]);
    }

    #[Route('/ajouter', name: 'app_watchlist_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        // Le propriétaire est fixé côté serveur, jamais par le formulaire.
        $item = (new WatchlistItem())->setUser($this->getUser());
        $form = $this->createForm(WatchlistItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Film ajouté à votre liste.');

            return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('watchlist/form.html.twig', ['form' => $form, 'title' => 'Ajouter à ma liste']);
    }

    #[Route('/{id}/modifier', name: 'app_watchlist_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(WatchlistItem $item, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyUnlessOwner($item);
        $form = $this->createForm(WatchlistItemType::class, $item, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Liste mise à jour.');

            return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('watchlist/form.html.twig', ['form' => $form, 'title' => $item->getMovie()->getTitle()]);
    }

    #[Route('/{id}/supprimer', name: 'app_watchlist_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(WatchlistItem $item, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyUnlessOwner($item);

        if ($this->isCsrfTokenValid('delete_watchlist'.$item->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($item);
            $em->flush();
            $this->addFlash('warning', 'Film retiré de votre liste.');
        }

        return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
    }

    /** Protection anti-IDOR : seul le propriétaire agit sur son élément. */
    private function denyUnlessOwner(WatchlistItem $item): void
    {
        if ($item->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }
    }
}
