<?php

namespace App\Controller\Teacher;

use App\Repository\CourseRepository;
use App\Repository\ModuleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/teacher')]
#[IsGranted('ROLE_ENSEIGNANT')]
class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'teacher_dashboard')]
    public function index(CourseRepository $courseRepository, ModuleRepository $moduleRepository): Response
    {
        $user = $this->getUser();
        $courses = $courseRepository->findBy(['enseignant' => $user]);
        
        $totalModules = 0;
        foreach ($courses as $course) {
            $totalModules += count($course->getModules());
        }

        return $this->render('teacher/dashboard.html.twig', [
            'courses' => $courses,
            'totalCourses' => count($courses),
            'totalModules' => $totalModules,
        ]);
    }
}

