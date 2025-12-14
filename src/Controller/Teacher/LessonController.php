<?php

namespace App\Controller\Teacher;

use App\Entity\Lesson;
use App\Entity\Module;
use App\Form\LessonType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/teacher/lesson')]
#[IsGranted('ROLE_ENSEIGNANT')]
class LessonController extends AbstractController
{
    #[Route('/module/{moduleId}/new', name: 'teacher_lesson_new', methods: ['GET', 'POST'])]
    public function new(Request $request, FormFactoryInterface $formFactory, int $moduleId, EntityManagerInterface $entityManager): Response
    {
        $module = $entityManager->getRepository(Module::class)->find($moduleId);
        
        if (!$module || $module->getCourse()->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $lesson = new Lesson();
        $lesson->setModule($module);
        
        $form = $formFactory->create(LessonType::class, $lesson);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($lesson);
            $entityManager->flush();

            $this->addFlash('success', 'Leçon créée avec succès !');

            return $this->redirectToRoute('teacher_course_show', ['id' => $module->getCourse()->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/lesson/new.html.twig', [
            'lesson' => $lesson,
            'module' => $module,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'teacher_lesson_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, FormFactoryInterface $formFactory, Lesson $lesson, EntityManagerInterface $entityManager): Response
    {
        // Check if the lesson's module's course belongs to the current teacher
        if ($lesson->getModule()->getCourse()->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $formFactory->create(LessonType::class, $lesson);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Leçon modifiée avec succès !');

            return $this->redirectToRoute('teacher_course_show', ['id' => $lesson->getModule()->getCourse()->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/lesson/edit.html.twig', [
            'lesson' => $lesson,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'teacher_lesson_delete', methods: ['POST'])]
    public function delete(Request $request, Lesson $lesson, EntityManagerInterface $entityManager): Response
    {
        // Check if the lesson's module's course belongs to the current teacher
        if ($lesson->getModule()->getCourse()->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $courseId = $lesson->getModule()->getCourse()->getId();

        if ($this->isCsrfTokenValid('delete'.$lesson->getId(), $request->request->get('_token'))) {
            $entityManager->remove($lesson);
            $entityManager->flush();

            $this->addFlash('success', 'Leçon supprimée avec succès !');
        }

        return $this->redirectToRoute('teacher_course_show', ['id' => $courseId], Response::HTTP_SEE_OTHER);
    }
}

