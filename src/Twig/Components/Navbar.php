<?php

namespace App\Twig\Components;

use App\Service\CartService;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class Navbar
{
    /**
     * @param string[] $supportedLocales
     */
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly CartService $cartService,
        private readonly Security $security,
        #[Autowire('%app.supported_locales%')]
        public readonly array $supportedLocales,
    ) {
    }

    public function getLocale(): string
    {
        return $this->requestStack->getCurrentRequest()?->getLocale() ?? 'fr';
    }

    public function getCartCount(): int
    {
        return $this->cartService->count();
    }

    public function isAdmin(): bool
    {
        return $this->security->isGranted('ROLE_ADMIN');
    }
}
