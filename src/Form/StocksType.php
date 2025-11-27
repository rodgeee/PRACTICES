<?php

namespace App\Form;

use App\Entity\Products;
use App\Entity\Stocks;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class StocksType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Product', EntityType::class, [
                'class' => Products::class,
                'choice_label' => function(Products $product) {
                    return $product->getName() . ' - ' . $product->getColor() . ' (' . $product->getSize() . ')';
                },
                'placeholder' => 'Select existing product (or fill form below to create new)',
                'required' => false,
                'mapped' => false,
                'label' => 'Existing Product',
                'label_attr' => ['class' => 'block text-sm font-medium text-gray-700 mb-1'],
                'attr' => [
                    'class' => 'w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand focus:border-brand transition-all'
                ],
            ])
            // Product fields (for creating new product)
            ->add('productName', TextType::class, [
                'label' => 'Product Name',
                'required' => false,
                'mapped' => false,
                'label_attr' => ['class' => 'block text-sm font-medium text-gray-700 mb-1'],
                'attr' => [
                    'maxlength' => 255,
                    'placeholder' => 'Enter product name',
                    'class' => 'w-full rounded-xl border border-gray-300 px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand focus:border-brand transition-all'
                ],
            ])
            ->add('productColor', TextType::class, [
                'label' => 'Color',
                'required' => false,
                'mapped' => false,
                'label_attr' => ['class' => 'block text-sm font-medium text-gray-700 mb-1'],
                'attr' => [
                    'maxlength' => 255,
                    'placeholder' => 'Enter color',
                    'class' => 'w-full rounded-xl border border-gray-300 px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand focus:border-brand transition-all'
                ],
            ])
            ->add('productSize', TextType::class, [
                'label' => 'Size Range',
                'required' => false,
                'mapped' => false,
                'label_attr' => ['class' => 'block text-sm font-medium text-gray-700 mb-1'],
                'attr' => [
                    'maxlength' => 255,
                    'placeholder' => 'e.g. US7 - US14',
                    'class' => 'w-full rounded-xl border border-gray-300 px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand focus:border-brand transition-all'
                ],
            ])
            ->add('productPrice', MoneyType::class, [
                'label' => 'Price',
                'currency' => false,
                'required' => false,
                'mapped' => false,
                'label_attr' => ['class' => 'block text-sm font-medium text-gray-700 mb-1'],
                'attr' => [
                    'class' => 'w-full rounded-xl border border-gray-300 px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand focus:border-brand transition-all pl-7'
                ],
                'scale' => 2,
            ])
            ->add('productDescription', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'mapped' => false,
                'label_attr' => ['class' => 'block text-sm font-medium text-gray-700 mb-1'],
                'attr' => [
                    'maxlength' => 300,
                    'rows' => 4,
                    'placeholder' => 'Enter product description',
                    'class' => 'w-full rounded-xl border border-gray-300 px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand focus:border-brand transition-all'
                ],
            ])
            ->add('productImage', TextType::class, [
                'label' => 'Image URL',
                'required' => false,
                'mapped' => false,
                'label_attr' => ['class' => 'block text-sm font-medium text-gray-700 mb-1'],
                'attr' => [
                    'maxlength' => 255,
                    'placeholder' => 'https://example.com/image.jpg',
                    'class' => 'w-full rounded-xl border border-gray-300 px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand focus:border-brand transition-all'
                ],
            ])
            // Stock fields
            ->add('Quantity', IntegerType::class, [
                'label' => 'Stock Quantity',
                'label_attr' => ['class' => 'block text-sm font-medium text-gray-700 mb-1'],
                'attr' => [
                    'min' => 0,
                    'class' => 'w-full rounded-xl border border-gray-300 px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand focus:border-brand transition-all'
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Stocks::class,
        ]);
    }
}

