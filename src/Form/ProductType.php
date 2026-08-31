<?php

namespace App\Form;

use App\Entity\Product;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\String\Slugger\SluggerInterface;
use Vich\UploaderBundle\Form\Type\VichImageType;

final class ProductType extends AbstractType
{
    public function __construct(
        private readonly SluggerInterface $slugger,
    ) {
    }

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
            // Runs on POST_SUBMIT, once the submitted name is already mapped onto
            // the entity, so the slug is set before Symfony's own POST_SUBMIT
            // validation listener checks the UniqueEntity constraint on it. Both
            // are registered at POST_SUBMIT, so a higher priority is required to
            // run first — same priority runs the validator first regardless of
            // registration order.
            ->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event): void {
                $product = $event->getForm()->getData();

                if ($product instanceof Product && null !== $product->getName()) {
                    $product->setSlug((string) $this->slugger->slug($product->getName())->lower());
                }
            }, 900)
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
