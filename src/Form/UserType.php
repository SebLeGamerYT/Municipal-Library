<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email')
            ->add('password')
            // ->add('roles') // on ne le laisse pas ici pour éviter de le modifier depuis le formulaire
            ->add('lastName')
            ->add('firstName')
            ->add('address')
            ->add('zipCode')
            ->add('birthDate', DateType::class, [
                'widget' => 'single_text', // calendrier moderne
                'years' => range(date('Y') - 100, date('Y')), // permet 100 ans en arrière
                'label' => 'Date de naissance',
            ])
            ->add('createdAt', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de création',
            ])
            ->add('updatedAt', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Dernière mise à jour',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}