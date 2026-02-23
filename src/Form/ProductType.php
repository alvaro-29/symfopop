<?php

namespace App\Form;

use App\Entity\Product;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\Validator\Constraints\Url;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Títol de l\'anunci',
                'constraints' => [
                    new NotBlank(['message' => 'El títol no pot estar buit.']),
                    new Length([
                        'min' => 3, 
                        'minMessage' => 'El títol ha de tenir com a mínim {{ limit }} caràcters.'
                    ])
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Descripció detallada',
                'constraints' => [
                    new NotBlank(['message' => 'La descripció és obligatòria.'])
                ],
            ])
            ->add('price', NumberType::class, [
                'label' => 'Preu (€)',
                'scale' => 2, // Permet fins a 2 decimals
                'constraints' => [
                    new NotBlank(['message' => 'Has d\'indicar un preu.']),
                    new Positive(['message' => 'El preu ha de ser més gran que zero.'])
                ],
            ])
            ->add('image', UrlType::class, [
                'label' => 'URL de la imatge',
                'constraints' => [
                    new NotBlank(['message' => 'Necessitem una imatge pel producte.']),
                    new Url(['message' => 'Si us plau, introdueix una adreça web vàlida (ex: https://...).'])
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
