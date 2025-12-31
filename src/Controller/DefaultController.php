<?php

namespace App\Controller;

use App\Repository\AuteurRepository;
use App\Repository\EmpruntRepository;
use App\Repository\LivreRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        LivreRepository $livreRepository,
        AuteurRepository $auteurRepository,
        EmpruntRepository $empruntRepository,
        UtilisateurRepository $utilisateurRepository
    ): Response {
        $totalLivres = $livreRepository->count([]);
        $livresDisponibles = $livreRepository->count(['disponible' => true]);
        $livresEmpruntes = $totalLivres - $livresDisponibles;
        $totalAuteurs = $auteurRepository->count([]);
        $totalUtilisateurs = $utilisateurRepository->count([]);
        $empruntsActifs = $empruntRepository->createQueryBuilder('e')
            ->where('e.dateretour IS NULL')
            ->getQuery()
            ->getResult();

        return $this->render('default/index.html.twig', [
            'totalLivres' => $totalLivres,
            'livresDisponibles' => $livresDisponibles,
            'livresEmpruntes' => $livresEmpruntes,
            'totalAuteurs' => $totalAuteurs,
            'totalUtilisateurs' => $totalUtilisateurs,
            'empruntsActifs' => count($empruntsActifs),
        ]);
    }
}