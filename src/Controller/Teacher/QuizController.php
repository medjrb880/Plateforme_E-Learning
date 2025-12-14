<?php

namespace App\Controller\Teacher;

use App\Entity\Module;
use App\Entity\QuizQuestion;
use App\Form\QuizQuestionType;
use App\Repository\QuizQuestionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/teacher/quiz')]
#[IsGranted('ROLE_ENSEIGNANT')]
class QuizController extends AbstractController
{
    #[Route('/module/{moduleId}', name: 'teacher_quiz_index', methods: ['GET'])]
    public function index(int $moduleId, QuizQuestionRepository $quizQuestionRepository, EntityManagerInterface $entityManager): Response
    {
        $module = $entityManager->getRepository(Module::class)->find($moduleId);
        
        if (!$module || $module->getCourse()->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $questions = $quizQuestionRepository->findBy(['module' => $module]);

        return $this->render('teacher/quiz/index.html.twig', [
            'questions' => $questions,
            'module' => $module,
        ]);
    }

    #[Route('/module/{moduleId}/new', name: 'teacher_quiz_new', methods: ['GET', 'POST'])]
    public function new(Request $request, FormFactoryInterface $formFactory, int $moduleId, EntityManagerInterface $entityManager): Response
    {
        $module = $entityManager->getRepository(Module::class)->find($moduleId);
        
        if (!$module || $module->getCourse()->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $quizQuestion = new QuizQuestion();
        $quizQuestion->setModule($module);
        
        $form = $formFactory->create(QuizQuestionType::class, $quizQuestion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($quizQuestion);
            $entityManager->flush();

            $this->addFlash('success', 'Question ajoutée avec succès !');

            return $this->redirectToRoute('teacher_quiz_index', ['moduleId' => $moduleId], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/quiz/new.html.twig', [
            'quiz_question' => $quizQuestion,
            'module' => $module,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'teacher_quiz_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, FormFactoryInterface $formFactory, QuizQuestion $quizQuestion, EntityManagerInterface $entityManager): Response
    {
        // Check if the quiz question's module's course belongs to the current teacher
        if ($quizQuestion->getModule()->getCourse()->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $formFactory->create(QuizQuestionType::class, $quizQuestion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Question modifiée avec succès !');

            return $this->redirectToRoute('teacher_quiz_index', ['moduleId' => $quizQuestion->getModule()->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/quiz/edit.html.twig', [
            'quiz_question' => $quizQuestion,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'teacher_quiz_delete', methods: ['POST'])]
    public function delete(Request $request, QuizQuestion $quizQuestion, EntityManagerInterface $entityManager): Response
    {
        // Check if the quiz question's module's course belongs to the current teacher
        if ($quizQuestion->getModule()->getCourse()->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $moduleId = $quizQuestion->getModule()->getId();

        if ($this->isCsrfTokenValid('delete'.$quizQuestion->getId(), $request->request->get('_token'))) {
            $entityManager->remove($quizQuestion);
            $entityManager->flush();

            $this->addFlash('success', 'Question supprimée avec succès !');
        }

        return $this->redirectToRoute('teacher_quiz_index', ['moduleId' => $moduleId], Response::HTTP_SEE_OTHER);
    }
}

