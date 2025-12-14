<?php

namespace App\Form;

use App\Entity\QuizQuestion;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class QuizQuestionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('question', TextareaType::class, [
                'label' => 'Question',
                'attr' => ['class' => 'form-control', 'rows' => 3]
            ])
            ->add('optionA', TextType::class, [
                'label' => 'Option A',
                'attr' => ['class' => 'form-control']
            ])
            ->add('optionB', TextType::class, [
                'label' => 'Option B',
                'attr' => ['class' => 'form-control']
            ])
            ->add('optionC', TextType::class, [
                'label' => 'Option C',
                'attr' => ['class' => 'form-control']
            ])
            ->add('correctAnswer', ChoiceType::class, [
                'label' => 'Bonne réponse',
                'choices' => [
                    'A' => 'A',
                    'B' => 'B',
                    'C' => 'C',
                ],
                'attr' => ['class' => 'form-control']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => QuizQuestion::class,
        ]);
    }
}

