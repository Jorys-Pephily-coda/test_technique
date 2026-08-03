<?php

namespace App\Form;

use App\Entity\Infos;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\LessThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;

class InfosTypeFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('rank', ChoiceType::class, [
                'attr' => ['class' => 'form-control'],
                'choices' => [
                    'Silver' => 'Silver',
                    'Iron' => 'Iron',
                    'Gold' => 'Gold',
                    'Platine' => 'Platine',
                    'Diamant' => 'Diamant',
                ]
            ])
            ->add('victoire', NumberType::class, [
                'attr' => ['class' => 'form-control'],
                'label' => 'victories (ex: 5)',
                'required' => true,
                'constraints' => [
                    new NotBlank(message: 'Please enter number of victories'),
                    new Length(
                        min: 1,
                        minMessage: 'Your number of victories should be at least 1 character',
                    ),
                    new GreaterThanOrEqual([
                        'value' => 0,
                        'message' => "Your number of victories can't be less than 0",
                    ]),
                ],
            ])
            ->add('defaite', NumberType::class, [
                'attr' => ['class' => 'form-control'],
                'label' => 'defeat (ex: 3)',
                'required' => true,
                'constraints' => [
                    new NotBlank(message: 'Please enter number of defeats'),
                    new Length(
                        min: 1,
                        minMessage: 'Your number of defeats should be at least 1 character',
                    ),
                    new GreaterThanOrEqual([
                        'value' => 0,
                        'message' => "Your number of defeats can't be less than 0",
                    ]),
                ],
            ])
            ->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'username',
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'update',
                'attr' => ['class' => 'btn btn-primary mt-2'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Infos::class,
        ]);
    }
}
