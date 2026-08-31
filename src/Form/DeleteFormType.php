<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * A fieldless form whose only purpose is CSRF-protecting a POST action
 * button (delete, clear, ...), the Symfony-idiomatic alternative to a raw
 * HTML <form> with a manually generated/verified CSRF token.
 */
final class DeleteFormType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'csrf_protection' => true,
        ]);
    }
}
