<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class Post
{
    private string $title;

    /** @var Collection<int, Comment> */
    private Collection $comments;

    public function __construct(string $title)
    {
        $this->title = $title;
        $this->comments = new ArrayCollection();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments->add($comment);
    }

    public function getComments(): Collection
    {
        return $this->comments;
    }
    public function hasCommentWithMoreThan100Likes(): bool
    {
        return $this->comments->exists(
            fn(int $key, Comment $comment) => $comment->getLikes() > 100
        );
    }
    public function hasApprovedCommentWithMoreThan100Likes(): bool
    {
        return $this->comments->exists(
            fn(int $key, Comment $comment) => $comment->isApproved() && $comment->getLikes() > 100
        );
    }
}