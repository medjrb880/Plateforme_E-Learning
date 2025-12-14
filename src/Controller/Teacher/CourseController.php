<?php

namespace App\Controller\Teacher;

use App\Entity\Course;
use App\Form\CourseType;
use App\Repository\CourseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/teacher/course')]
#[IsGranted('ROLE_ENSEIGNANT')]
class CourseController extends AbstractController
{
    #[Route('/', name: 'teacher_course_index', methods: ['GET'])]
    public function index(CourseRepository $courseRepository): Response
    {
        $user = $this->getUser();
        $courses = $courseRepository->findBy(['enseignant' => $user]);

        return $this->render('teacher/course/index.html.twig', [
            'courses' => $courses,
        ]);
    }

    #[Route('/new', name: 'teacher_course_new', methods: ['GET', 'POST'])]
    public function new(Request $request, FormFactoryInterface $formFactory, EntityManagerInterface $entityManager): Response
    {
        $course = new Course();
        $course->setEnseignant($this->getUser());
        
        $form = $formFactory->create(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle image upload
            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                $imageFile->move(
                    $this->getParameter('kernel.project_dir').'/public/uploads',
                    $newFilename
                );
                $course->setImage($newFilename);
            }

            $entityManager->persist($course);
            $entityManager->flush();

            $this->addFlash('success', 'Cours créé avec succès !');

            return $this->redirectToRoute('teacher_course_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/course/new.html.twig', [
            'course' => $course,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'teacher_course_show', methods: ['GET'])]
    public function show(Course $course): Response
    {
        // Check if the course belongs to the current teacher
        if ($course->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('teacher/course/show.html.twig', [
            'course' => $course,
        ]);
    }

    #[Route('/{id}/edit', name: 'teacher_course_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, FormFactoryInterface $formFactory, Course $course, EntityManagerInterface $entityManager): Response
    {
        // Check if the course belongs to the current teacher
        if ($course->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $formFactory->create(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle image upload
            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile) {
                // Delete old image if exists
                if ($course->getImage()) {
                    $oldImagePath = $this->getParameter('kernel.project_dir').'/public/uploads/'.$course->getImage();
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                $imageFile->move(
                    $this->getParameter('kernel.project_dir').'/public/uploads',
                    $newFilename
                );
                $course->setImage($newFilename);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Cours modifié avec succès !');

            return $this->redirectToRoute('teacher_course_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/course/edit.html.twig', [
            'course' => $course,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'teacher_course_delete', methods: ['POST'])]
    public function delete(Request $request, Course $course, EntityManagerInterface $entityManager): Response
    {
        // Check if the course belongs to the current teacher
        if ($course->getEnseignant() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete'.$course->getId(), $request->request->get('_token'))) {
            // Delete image if exists
            if ($course->getImage()) {
                $imagePath = $this->getParameter('kernel.project_dir').'/public/uploads/'.$course->getImage();
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $entityManager->remove($course);
            $entityManager->flush();

            $this->addFlash('success', 'Cours supprimé avec succès !');
        }

        return $this->redirectToRoute('teacher_course_index', [], Response::HTTP_SEE_OTHER);
    }
}

