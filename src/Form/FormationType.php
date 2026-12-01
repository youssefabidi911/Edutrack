<?php

namespace App\Form;

use App\Entity\Departement;
use App\Entity\Formation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FormationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la formation',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : Informatique de gestion',
                ],
            ])

            ->add('niveau', TextType::class, [
                'label' => 'Niveau académique',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : Licence, Master, Ingénieur',
                ],
            ])

            ->add('department', EntityType::class, [
                'class' => Departement::class,
                'choice_label' => 'nom',
                'placeholder' => '-- Sélectionner un département --',
                'label' => 'Département',
                'required' => true,
            ])

            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Décrivez cette formation...',
                    'rows' => 5,
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Formation::class,
        ]);
    }
}
