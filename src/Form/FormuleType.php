<?php

namespace App\Form;

use App\Entity\Formule;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;




class FormuleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' =>'Nom de la formule',
                'label_attr' => [
                    'class' => 'form-label'
                ],
                'attr' => [
                    'placeholder' => 'Exemple : Formule essentielle',
                    'class' => 'form-control'
                ]
            ])

            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => true,
                'label_attr' => [
                    'class' => 'form-label'
                ],
                'attr' => [
                    'placeholder' => 'Description de la formule',
                    'rows' => 4,
                    'class' => 'form-control'
                ]
            ])
            ->add('montantMensuel', NumberType::class, [
                'label' => 'Montant mensuel (€)',
                'scale' => 2,
                'html5' => true,
                'label_attr' => [
                    'class' => 'form-label'
                ],
                'attr' => [
                    'min' => 0,
                    'step' => 0.01,
                    'placeholder' => 'Exemple : 35.00',
                    'class' => 'form-control'
                ]
            ])
            ->add('montantBeneficiaire', NumberType::class, [
                'label' => 'Montant mensuel par bénéficiaire (€)',
                'scale' => 2,
                'html5' => true,
                'required' => true,
                'label_attr' => [
                    'class' => 'form-label'
                ],
                'attr' => [
                    'min' => 0,
                    'step' => 0.01,
                    'placeholder' => 'Exemple : 10.00',
                    'class' => 'form-control'
                ]
            ])
            ->add('tauxRemboursement', IntegerType::class, [
                'label' => 'Taux de remboursement',
                'required' => true,
                'label_attr' => [
                    'class' => 'form-label'
                ],
                'attr' => [
                    'min' => 0,
                    'max' => 300,
                    'placeholder' => 'Exemple : 80.00',
                    'class' => 'form-control'
                ]
            ])
            ->add('actif', CheckboxType::class, [
                'label' => 'Actif',
                'required' => false,
                'label_attr' => [
                    'class' => 'form-label'
                ],
                'attr' => [
                    'class' => 'form-check-input'
                ]
            ])

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Formule::class,
        ]);
    }
}
