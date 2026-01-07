<?php

namespace App\Form;

use App\Entity\DemandeRv;
use App\Enum\Specialite;
use App\Enum\TypePrestation;
use App\Enum\TypeRv;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DemandeRvType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateTimeType::class, ['widget' => 'single_text', 'label' => 'Date'])
            ->add('typeRv', ChoiceType::class, [
                'label' => 'Sélectionner le type de rendez-vous',
                'choices' => [
                    'Prestation' => TypeRv::PRESTATION->value,
                    'Consultation' => TypeRv::CONSULTATION->value,
                ],
                'mapped' => true,
            ])
            ->add('typePrestation', ChoiceType::class, [
                'label' => 'Sélectionnez votre type de prestation',
                'choices' => [
                    'Analyse' => TypePrestation::ANALYSE->value,
                    'Échographie' => TypePrestation::ECHOGRAPHIE->value,
                ],
                'required' => false,
            ])
            ->add('specialite', ChoiceType::class, [
                'label' => 'Sélectionnez une spécialité',
                'choices' => [
                    'Généraliste' => Specialite::GENERALISTE->value,
                    'Ophtalmologiste' => Specialite::OPHTALMOLOGISTE->value,
                ],
                'required' => false,
            ])
            ->add('save', SubmitType::class, ['label' => 'Valider la demande'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DemandeRv::class,
        ]);
    }
}
