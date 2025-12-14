<?php

namespace App\Controller\Student;

use App\Entity\Lesson;
use App\Entity\Progress;
use App\Repository\ProgressRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/student/lesson')]
#[IsGranted('ROLE_STUDENT')]
class LessonController extends AbstractController
{
    #[Route('/{id}', name: 'student_lesson_show', methods: ['GET'])]
    public function show(Lesson $lesson, ProgressRepository $progressRepository, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        
        // Check if lesson is already marked as completed
        $progress = $progressRepository->findOneBy([
            'student' => $user,
            'lesson' => $lesson
        ]);
        
        // If not completed, mark it as completed
        if (!$progress) {
            $progress = new Progress();
            $progress->setStudent($user);
            $progress->setLesson($lesson);
            $progress->setCompleted(true);
            $progress->setCompletedAt(new \DateTime());
            
            $entityManager->persist($progress);
            $entityManager->flush();
        } elseif (!$progress->isCompleted()) {
            $progress->setCompleted(true);
            $progress->setCompletedAt(new \DateTime());
            $entityManager->flush();
        }

        // Get next and previous lessons
        $module = $lesson->getModule();
        $lessons = $module->getLessons()->toArray();
        $currentIndex = array_search($lesson, $lessons);
        
        $nextLesson = null;
        $previousLesson = null;
        
        if ($currentIndex !== false) {
            if (isset($lessons[$currentIndex + 1])) {
                $nextLesson = $lessons[$currentIndex + 1];
            }
            if (isset($lessons[$currentIndex - 1])) {
                $previousLesson = $lessons[$currentIndex - 1];
            }
        }

        return $this->render('student/lesson/show.html.twig', [
            'lesson' => $lesson,
            'nextLesson' => $nextLesson,
            'previousLesson' => $previousLesson,
        ]);
    }
}

