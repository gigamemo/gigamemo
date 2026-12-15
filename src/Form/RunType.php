<?php

namespace App\Form;

use App\Entity\Card;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RunType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('question')
            ->add('answerTemplate')
            ->add('answer')
        ;

        $buttonOptions = [
            'attr' => ['class' => 'btn btn-primary w-100'],
            'row_attr' => ['class' => 'flex-fill'],
        ];

        $builder
            ->add('learning', SubmitType::class, $buttonOptions + ['label' => 'Learning'])
            ->add('reduce',   SubmitType::class, $buttonOptions + ['label' => 'Reduce'])
            ->add('maintain', SubmitType::class, $buttonOptions + ['label' => 'Maintain'])
            ->add('extend',   SubmitType::class, $buttonOptions + ['label' => 'Extend'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Card::class,
        ]);
    }
}
