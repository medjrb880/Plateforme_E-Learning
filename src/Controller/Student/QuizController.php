<?php

namespace App\Controller\Student;

use App\Entity\Module;
use App\Entity\QuizQuestion;
use App\Entity\QuizResult;
use App\Repository\QuizQuestionRepository;
use App\Repository\QuizResultRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/student/quiz')]
#[IsGranted('ROLE_STUDENT')]
class QuizController extends AbstractController
{
    #[Route('/module/{id}/take', name: 'student_quiz_take', methods: ['GET', 'POST'])]
    public function take(Request $request, Module $module, QuizQuestionRepository $quizQuestionRepository, QuizResultRepository $quizResultRepository, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        
        // Check if student already took this quiz
        $existingResult = $quizResultRepository->findOneBy([
            'student' => $user,
            'module' => $module
        ]);
        
        if ($existingResult) {
            $this->addFlash('info', 'Vous avez déjà passé ce quiz. Score: ' . $existingResult->getScore() . '%');
            return $this->redirectToRoute('student_quiz_result', ['id' => $module->getId()]);
        }

        $questions = $quizQuestionRepository->findBy(['module' => $module]);
        
        if (empty($questions)) {
            $this->addFlash('warning', 'Ce module n\'a pas encore de quiz.');
            return $this->redirectToRoute('student_course_show', ['id' => $module->getCourse()->getId()]);
        }

        if ($request->isMethod('POST')) {
            $answers = $request->request->all('answers');
            $correct = 0;
            $total = count($questions);
            
            foreach ($questions as $question) {
                $questionId = $question->getId();
                if (isset($answers[$questionId]) && $answers[$questionId] === $question->getCorrectAnswer()) {
                    $correct++;
                }
            }
            
            $score = round(($correct / $total) * 100);
            
            // Save result
            $result = new QuizResult();
            $result->setStudent($user);
            $result->setModule($module);
            $result->setScore($score);
            $result->setCompletedAt(new \DateTime());
            
            $entityManager->persist($result);
            $entityManager->flush();
            
            return $this->redirectToRoute('student_quiz_result', ['id' => $module->getId()]);
        }

        return $this->render('student/quiz/take.html.twig', [
            'module' => $module,
            'questions' => $questions,
        ]);
    }

    #[Route('/module/{id}/result', name: 'student_quiz_result', methods: ['GET'])]
    public function result(Module $module, QuizResultRepository $quizResultRepository): Response
    {
        $user = $this->getUser();
        
        $result = $quizResultRepository->findOneBy([
            'student' => $user,
            'module' => $module
        ]);
        
        if (!$result) {
            $this->addFlash('warning', 'Vous n\'avez pas encore passé ce quiz.');
            return $this->redirectToRoute('student_quiz_take', ['id' => $module->getId()]);
        }

        $passed = $result->getScore() >= 50;

        return $this->render('student/quiz/result.html.twig', [
            'module' => $module,
            'result' => $result,
            'passed' => $passed,
        ]);
    }
}

