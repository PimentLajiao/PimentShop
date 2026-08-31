<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class AddToCartData
{
    #[Assert\Range(min: 1, max: 100)]
    public int $quantity = 1;
}
