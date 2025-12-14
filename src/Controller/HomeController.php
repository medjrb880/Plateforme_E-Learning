<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        // Redirect based on user role
        if ($this->getUser()) {
            $roles = $this->getUser()->getRoles();
            
            if (in_array('ROLE_ENSEIGNANT', $roles)) {
                return $this->redirectToRoute('teacher_dashboard');
            } elseif (in_array('ROLE_STUDENT', $roles)) {
                return $this->redirectToRoute('student_course_index');
            }
        }

        return $this->render('home/index.html.twig');
    }
}

