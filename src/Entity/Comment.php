<?php

namespace App\Entity;

class Comment
{
    private bool $isApproved;
    private int $likes;

    public function __construct(bool $isApproved, int $likes)
    {
        $this->isApproved = $isApproved;
        $this->likes = $likes;
    }

    public function isApproved(): bool
    {
        return $this->isApproved;
    }

    public function getLikes(): int
    {
        return $this->likes;
    }
}