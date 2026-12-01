<?php

namespace App\Form;

use App\Entity\Formation;
use App\Entity\Matiere;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MatiereType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la matière',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : Programmation Web',
                ],
            ])

            ->add('code', TextType::class, [
                'label' => 'Code de la matière',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : INF101',
                ],
            ])

            ->add('coefficient', NumberType::class, [
                'label' => 'Coefficient',
                'required' => true,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'placeholder' => 'Ex : 2',
                    'min' => 0,
                    'step' => '0.01',
                ],
            ])

            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Décrivez cette matière...',
                    'rows' => 5,
                ],
            ])

            ->add('formation', EntityType::class, [
                'class' => Formation::class,
                'choice_label' => 'nom',
                'placeholder' => '-- Sélectionner une formation --',
                'label' => 'Formation associée',
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Matiere::class,
        ]);
    }
}
