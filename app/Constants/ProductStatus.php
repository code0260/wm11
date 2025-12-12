<?php

namespace App\Constants;

class ProductStatus
{
    public const PUBLISHED = 'published';
    public const DRAFT = 'draft';

    public static function all(): array
    {
        return [
            self::PUBLISHED,
            self::DRAFT,
        ];
    }
}
