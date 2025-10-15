<?php

namespace App\Form;

use App\Entity\Book;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\CallbackTransformer;

class BookType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('isbn', TextType::class, [
                'label' => 'ISBN',
                'required' => true,
                'empty_data' => '',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'L\'ISBN est obligatoire.']),
                    new Assert\Length([
                        'min' => 10,
                        'max' => 13,
                        'minMessage' => 'L\'ISBN doit contenir au moins {{ limit }} caractères.',
                        'maxMessage' => 'L\'ISBN ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                    new Assert\Regex([
                        'pattern' => '/^\d+$/',
                        'message' => 'L\'ISBN doit contenir uniquement des chiffres.'
                    ]),
                ],
            ])
            ->add('title', TextType::class, [
                'label' => 'Titre',
                'required' => true,
            ])
            ->add('summary', TextareaType::class, [
                'label' => 'Résumé',
                'required' => true,
            ])
            ->add('publicationYear', IntegerType::class, [
                'label' => 'Année de publication',
                'required' => true,
            ])
            ->add('issueDate', DateType::class, [
                'label' => 'Date de sortie',
                'widget' => 'single_text',
                'required' => false,
                'html5' => true,
                'input' => 'datetime_immutable',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Créer le livre',
            ]);

        // Transformer pour forcer l'ISBN en string
        $builder->get('isbn')
            ->addModelTransformer(new CallbackTransformer(
                fn($isbn) => $isbn,          // entité → formulaire
                fn($isbn) => (string) $isbn  // formulaire → entité
            ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
        ]);
    }
}