<?php

namespace App\Controller;

use App\Form\InfosTypeFormType;
use App\Entity\Infos;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Polyfill\Intl\Idn\Info;

final class InfosController extends AbstractController
{
    #[Route('/infos/update', name: 'app_infos_update')]
    #[IsGranted('ROLE_ADMIN')]
    public function update(EntityManagerInterface $em, Request $request): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $infos = new Infos();

        $form = $this->createForm(InfosTypeFormType::class, $infos); // Materialisation du formulaire
        $form->handleRequest($request); // Récupération des données du formulaire

        if ($form->isSubmitted() && $form->isValid()) { // si le formulaire est soumis et valide

            $infos->setUser($form->get('user')->getData());
            $infos->setRank($form->get('rank')->getData());
            $infos->setVictoire($form->get('victoire')->getData());
            $infos->setDefaite($form->get('defaite')->getData());


            $em->persist($infos);
            $em->flush();

            return $this->redirectToRoute('app_user');
        }

        return $this->render('infos/update.html.twig', [
            'infos' => $infos,
            'updateform' => $form->createView(),
        ]);
    }

    #[Route('/infos/delete', name: 'app_infos_delete')]
    public function delete(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $infos = $user->getInfos();
        if (!$infos) {
            return $this->redirectToRoute('app_user');
        }

        $em->remove($infos);
        $infos->setUser($user);
        $user->setInfos($infos);
        $em->flush();

        return $this->redirectToRoute('app_user');
    }
}
