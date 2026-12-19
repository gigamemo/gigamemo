<?php

namespace App\Form;

use App\Entity\Card;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RunType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('question', options: [
                'attr' => [
                    'readonly' => true,
                ],
            ])
            ->add('answer', options: [
                'attr' => [
                    'readonly' => true,
                ],
            ])
            ->add('testAnswer', TextType::class, [
                'mapped' => false,
                'required' => false,
                'data' => $options['data']->getAnswerTemplate(),
            ])
            ->add('check',    ButtonType::class)
            ->add('learning', SubmitType::class)
            ->add('reduce',   SubmitType::class)
            ->add('maintain', SubmitType::class)
            ->add('extend',   SubmitType::class)

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Card::class,
        ]);
    }
}
