<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserTypeFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/user', name: 'app_user')]
    public function index(): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'user' => $user,
        ]);
    }

    #[Route('/user/update', name: 'app_user_update')]
    public function update(EntityManagerInterface $em, Request $request, UserPasswordHasherInterface $ph): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(UserTypeFormType::class, $user); // Materialialisation du formulaire
        $form->handleRequest($request); // Récupération des données du formulaire

        if ($form->isSubmitted() && $form->isValid()) { // si le formulaire est soumis et valide

            $user = $form->getData(); // on récupère l'utilisateur

            $plainPassword = $form->get('password')->getData(); // on récupère le mot de passe en clair
            if ($plainPassword) {
                $hashedPassword = $ph->hashPassword($user, $plainPassword);
                $user->setPassword($hashedPassword);
            }

            $em->persist($user);
            $em->flush();

            return $this->redirectToRoute('app_user');
        }

        return $this->render('user/update.html.twig', [
            'user' => $user,
            'updateform' => $form->createView(),
        ]);
    }

    #[Route('/user/delete', name: 'app_user_delete')]
    public function delete(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $em->remove($user);
        $em->flush();

        return $this->redirectToRoute('app_login');
    }
}
