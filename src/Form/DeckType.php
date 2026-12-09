<?php

namespace App\Form;

use App\Entity\Deck;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DeckType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', null, [
                'empty_data' => '',
            ]);

        if ($options['parent']) {

            $builder->add('deckParent', EntityType::class, [
                'class' => Deck::class,
                'choice_label' => 'name',
                'placeholder' => 'Aucun deck parent',
                'required' => false,
            ]);
        };
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Deck::class,
            'attr' => [
                'novalidate' => 'novalidate',
            ],
            'parent' => false,
        ]);

        $resolver->setAllowedTypes('parent', 'bool');
    }
}
