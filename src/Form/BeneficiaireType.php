<?php

namespace App\Form;

use App\Entity\Adherent;
use App\Entity\Beneficiaire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BeneficiaireType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
            ])
            ->add('dateNaissance', DateType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
                'html5' => true,
            ])
            ->add('lienParente', ChoiceType::class, [
                'label' => 'Lien de parenté',
                'placeholder' => 'Sélectionner un lien de parenté',
                'choices' => [
                    'Conjoint(e)' => 'Conjoint(e)',
                    'Enfant' => 'Enfant',
                    'Père' => 'Père',
                    'Mère' => 'Mère',
                    'Frère' => 'Frère',
                    'Sœur' => 'Sœur',
                    'Autre' => 'Autre',
                ],
                'attr' => [
                    'class' => 'form-select',
                ],
        ])
            ->add('numeroSecuriteSocial', TextType::class, [
                'label' => 'Numéro de sécurité sociale',
                'required' => false,
            ])
            ->add('actif', CheckboxType::class, [
                'label' => 'Bénéficiaire actif',
                'required' => false,
            ])
            ->add('adherent', EntityType::class, [
                'class' => Adherent::class,
                'choice_label' => function (Adherent $adherent): string {
                    return $adherent->getNumeroAdherent()
                        . ' - '
                        . $adherent->getNom()
                        . ' '
                        . $adherent->getPrenom();
                },
                'label' => 'Adhérent',
                'placeholder' => 'Sélectionner un adhérent',
                'disabled' => $options['adherent_locked'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Beneficiaire::class,
            'adherent_locked' => false,
        ]);
    }
}
