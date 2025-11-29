<?php
namespace App\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;

class StringToArrayTransformer implements DataTransformerInterface
{
    public function transform($value)
    {
        // transform array to string for the form
        return $value[0] ?? 'ROLE_CLIENT';
    }

    public function reverseTransform($value)
    {
        // transform string back to array for the User entity
        return [$value];
    }
}
