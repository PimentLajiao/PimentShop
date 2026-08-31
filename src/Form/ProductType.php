<?php

namespace App\Form;

use App\Entity\Product;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichImageType;

final class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'admin.product.name',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'admin.product.description',
            ])
            ->add('price', MoneyType::class, [
                'label' => 'admin.product.price',
                'currency' => 'EUR',
            ])
            ->add('imageFile', VichImageType::class, [
                'label' => 'admin.product.image',
                'required' => false,
                'allow_delete' => true,
                'download_uri' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
            // Distinct token id so this form uses classic session-based CSRF
            // instead of the app-wide stateless "submit" token id, which
            // requires a Stimulus controller that isn't currently bootstrapped.
            'csrf_token_id' => 'product_form',
        ]);
    }
}
