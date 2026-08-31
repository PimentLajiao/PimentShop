<?php

namespace App\Form;

use App\Dto\AddToCartData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class UpdateCartType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('quantity', ChoiceType::class, [
                'label' => 'cart.quantity',
                'label_attr' => ['class' => 'visually-hidden'],
                'choices' => array_combine(range(1, 100), range(1, 100)),
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'cart.update',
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
            'csrf_token_id' => 'update_cart',
        ]);
    }
}
