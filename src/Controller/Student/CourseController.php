<?php

namespace App\Controller\Student;

use App\Entity\Course;
use App\Entity\Progress;
use App\Repository\CourseRepository;
use App\Repository\ProgressRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/student/course')]
#[IsGranted('ROLE_STUDENT')]
class CourseController extends AbstractController
{
    #[Route('/', name: 'student_course_index', methods: ['GET'])]
    public function index(CourseRepository $courseRepository, ProgressRepository $progressRepository): Response
    {
        $courses = $courseRepository->findAll();
        $user = $this->getUser();
        
        // Calculate progress for each course
        $courseProgress = [];
        foreach ($courses as $course) {
            $totalLessons = 0;
            $completedLessons = 0;
            
            foreach ($course->getModules() as $module) {
                foreach ($module->getLessons() as $lesson) {
                    $totalLessons++;
                    $progress = $progressRepository->findOneBy([
                        'student' => $user,
                        'lesson' => $lesson,
                        'completed' => true
                    ]);
                    if ($progress) {
                        $completedLessons++;
                    }
                }
            }
            
            $courseProgress[$course->getId()] = $totalLessons > 0 
                ? round(($completedLessons / $totalLessons) * 100) 
                : 0;
        }

        return $this->render('student/course/index.html.twig', [
            'courses' => $courses,
            'courseProgress' => $courseProgress,
        ]);
    }

    #[Route('/{id}', name: 'student_course_show', methods: ['GET'])]
    public function show(Course $course, ProgressRepository $progressRepository): Response
    {
        $user = $this->getUser();
        
        // Calculate progress for each module
        $moduleProgress = [];
        foreach ($course->getModules() as $module) {
            $totalLessons = count($module->getLessons());
            $completedLessons = 0;
            
            foreach ($module->getLessons() as $lesson) {
                $progress = $progressRepository->findOneBy([
                    'student' => $user,
                    'lesson' => $lesson,
                    'completed' => true
                ]);
                if ($progress) {
                    $completedLessons++;
                }
            }
            
            $moduleProgress[$module->getId()] = $totalLessons > 0 
                ? round(($completedLessons / $totalLessons) * 100) 
                : 0;
        }

        return $this->render('student/course/show.html.twig', [
            'course' => $course,
            'moduleProgress' => $moduleProgress,
        ]);
    }
}

