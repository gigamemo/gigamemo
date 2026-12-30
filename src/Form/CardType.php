<?php

namespace App\Form;

use App\Entity\Card;
use App\Entity\Deck;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CardType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('position')
            ->add('question')
            ->add('answer')
            ->add('answerTemplate')
            ->add('deck', EntityType::class, options: [
                'class' => Deck::class,
                'choice_label' => 'name',
                'attr' => [
                    'disabled' => true,
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Card::class,
        ]);
    }
}
