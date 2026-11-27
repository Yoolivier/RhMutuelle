<?php

namespace App\Form;

use App\Entity\Adherent;
use App\Entity\Contrat;
use App\Entity\Formule;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContratType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateDebut', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'label_attr' => ['class' => 'form-label'],
                'attr' => ['class' => 'form-control'],
            ])

            ->add('dateFin', DateType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
                'required' => false,
                'label_attr' => ['class' => 'form-label'],
                'attr' => ['class' => 'form-control'],
            ])

            ->add('statut', ChoiceType::class, [
                'label' => 'Statut du contrat',
                'choices' => [
                    'En attente' => 'en_attente',
                    'Actif' => 'actif',
                    'Résilié' => 'resilie',

                ],
                'label_attr' => ['class' => 'form-label'],
                'attr' => [
                    'class' => 'form-select',
                    'placeholder' => 'Sélectionner un statut',
                ],
            ])

            ->add('adherent', EntityType::class, [
                'class' => Adherent::class,
                'choice_label' => fn (Adherent $adherent) =>
                    $adherent->getNumeroAdherent().' - '.
                    $adherent->getNom().' '.$adherent->getPrenom(),
                'label' => 'Adhérent',
                'placeholder' => 'Sélectionner un adhérent',
                'label_attr' => ['class' => 'form-label'],
                'attr' => ['class' => 'form-select'],
            ])

            ->add('formule', EntityType::class, [
                'class' => Formule::class,
                'choice_label' => 'nom',
                'label' => 'Formule de mutuelle',
                'placeholder' => 'Sélectionner une formule',
                'label_attr' => ['class' => 'form-label'],
                'attr' => ['class' => 'form-select'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contrat::class,
        ]);
    }
}

