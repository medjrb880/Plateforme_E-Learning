<?php

namespace App\Controller\Teacher;

use App\Entity\Course;
use App\Entity\Module;
use App\Form\ModuleType;
use App\Repository\ModuleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/teacher/module')]
#[IsGranted('ROLE_ENSEIGNANT')]
class ModuleController extends AbstractController
{
    #[Route('/course/{courseId}/new', name: 'teacher_module_new', methods: ['GET', 'POST'])]
    public function new(Request $request, FormFactoryInterface $formFactory, int $courseId, EntityManagerInterface $entityManager): Response
    {
        $course = $entityManager->getRepository(Course::class)->find($courseId);
        
        if (!$course || $course->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $module = new Module();
        $module->setCourse($course);
        
        $form = $formFactory->create(ModuleType::class, $module);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($module);
            $entityManager->flush();

            $this->addFlash('success', 'Module créé avec succès !');

            return $this->redirectToRoute('teacher_course_show', ['id' => $courseId], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/module/new.html.twig', [
            'module' => $module,
            'course' => $course,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'teacher_module_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, FormFactoryInterface $formFactory, Module $module, EntityManagerInterface $entityManager): Response
    {
        // Check if the module's course belongs to the current teacher
        if ($module->getCourse()->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $formFactory->create(ModuleType::class, $module);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Module modifié avec succès !');

            return $this->redirectToRoute('teacher_course_show', ['id' => $module->getCourse()->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/module/edit.html.twig', [
            'module' => $module,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'teacher_module_delete', methods: ['POST'])]
    public function delete(Request $request, Module $module, EntityManagerInterface $entityManager): Response
    {
        // Check if the module's course belongs to the current teacher
        if ($module->getCourse()->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $courseId = $module->getCourse()->getId();

        if ($this->isCsrfTokenValid('delete'.$module->getId(), $request->request->get('_token'))) {
            $entityManager->remove($module);
            $entityManager->flush();

            $this->addFlash('success', 'Module supprimé avec succès !');
        }

        return $this->redirectToRoute('teacher_course_show', ['id' => $courseId], Response::HTTP_SEE_OTHER);
    }
}

