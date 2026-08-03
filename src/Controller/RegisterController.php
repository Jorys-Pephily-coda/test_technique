<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserTypeFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class RegisterController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function index(EntityManagerInterface $em, Request $request, UserPasswordHasherInterface $ph): Response
    {
        $user  = new User();

        $form = $this->createForm(UserTypeFormType::class, $user); // Materialialisation du formulaire
        $form->handleRequest($request); // Récupération des données du formulaire

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setUsername($form->get('username')->getData());
            $user->setEmail($form->get('email')->getData());
            $plainPassword = $form->get('password')->getData(); // on récupère le mot de passe en clair
            $hashedPassword = $ph->hashPassword($user, $plainPassword); // on le hash
            $user->setPassword($hashedPassword);

            $em->persist($user); // On prepare la requete a etre executer
            $em->flush(); // Execution de la requete
            $this->addFlash('success', 'Your account has been created successfully!');


            $session = $request->getSession();
            $session->set('user_id', $user->getId()); // Stockage de l'ID de l'utilisateur dans la session

            return $this->redirectToRoute('app_login'); // Redirection vers la page de connexion

        }
        return $this->render('register/index.html.twig', [
            'registerform' => $form->createView()
        ]);
    }
}
