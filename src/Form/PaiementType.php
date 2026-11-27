<?php

namespace App\Form;

use App\Entity\Paiement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThan;

class PaiementType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('montant', NumberType::class, [
                'label' => 'Montant du paiement (€)',
                'scale' => 2,
                'html5' => true,
                'constraints' => [
                    new GreaterThan(
                        value: 0,
                        message: 'Le montant doit être supérieur à zéro.'
                    ),
                ],
                'attr' => [
                    'min' => 0.01,
                    'step' => 0.01,
                    'placeholder' => 'Exemple : 20.00',
                    'class' => 'form-control',
                ],
                'label_attr' => [
                    'class' => 'form-label',
                ],
            ])

            ->add('datePaiement', DateTimeType::class, [
                'label' => 'Date et heure du paiement',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'data' => new \DateTimeImmutable(),
                'label_attr' => [
                    'class' => 'form-label',
                ],
                'attr' => [
                    'class' => 'form-control',
                ],
            ])

            ->add('modePaiement', ChoiceType::class, [
                'label' => 'Mode de paiement',
                'placeholder' => 'Choisir un mode de paiement',
                'choices' => [
                    'Espèces' => 'especes',
                    'Carte bancaire' => 'carte',
                    'Virement bancaire' => 'virement',
                    'Chèque' => 'cheque',
                    'Prélèvement' => 'prelevement',
                ],
                'label_attr' => [
                    'class' => 'form-label',
                ],
                'attr' => [
                    'class' => 'form-select',
                ],
            ])

            ->add('reference', TextType::class, [
                'label' => 'Référence du paiement (facultatif)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Exemple : REF-2026-001',
                    'class' => 'form-control',
                ],
                'label_attr' => [
                    'class' => 'form-label',
                ],
            ])

            ->add('commentaire', TextareaType::class, [
                'label' => 'Commentaire (facultatif)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Informations complémentaires...',
                    'rows' => 3,
                    'class' => 'form-control',
                ],
                'label_attr' => [
                    'class' => 'form-label',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Paiement::class,
        ]);
    }
}
