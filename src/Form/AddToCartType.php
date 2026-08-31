<?php

namespace App\Form;

use App\Dto\AddToCartData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class AddToCartType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('quantity', ChoiceType::class, [
                'label' => 'cart.quantity',
                'choices' => array_combine(range(1, 100), range(1, 100)),
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'cart.add_to_cart',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AddToCartData::class,
            // Distinct token id so this form uses classic session-based CSRF
            // instead of the app-wide stateless "submit" token id, which
            // requires a Stimulus controller that isn't currently bootstrapped.
            'csrf_token_id' => 'add_to_cart',
        ]);
    }
}
