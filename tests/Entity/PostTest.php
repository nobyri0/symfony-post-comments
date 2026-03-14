<?php

namespace App\Tests\Entity;

use App\Entity\Comment;
use App\Entity\Post;
use PHPUnit\Framework\TestCase;

class PostTest extends TestCase
{

    public function testHasCommentWithMoreThan100LikesReturnsTrue(): void
    {
        $post = new Post('Test');
        $post->addComment(new Comment(false, 50));
        $post->addComment(new Comment(false, 150));

        $this->assertTrue($post->hasCommentWithMoreThan100Likes());
    }

    public function testHasCommentWithMoreThan100LikesReturnsFalse(): void
    {
        $post = new Post('Test');
        $post->addComment(new Comment(true, 99));
        $post->addComment(new Comment(false, 100)); 

        $this->assertFalse($post->hasCommentWithMoreThan100Likes());
    }

    public function testHasCommentWithMoreThan100LikesEmptyCollection(): void
    {
        $post = new Post('Empty');

        $this->assertFalse($post->hasCommentWithMoreThan100Likes());
    }

    public function testHasApprovedCommentWithMoreThan100LikesReturnsTrue(): void
    {
        $post = new Post('Test');
        $post->addComment(new Comment(false, 200)); 
        $post->addComment(new Comment(true, 150));  

        $this->assertTrue($post->hasApprovedCommentWithMoreThan100Likes());
    }

    public function testHasApprovedCommentWithMoreThan100LikesReturnsFalse(): void
    {
        $post = new Post('Test');
        $post->addComment(new Comment(false, 200)); 
        $post->addComment(new Comment(true, 50));   

        $this->assertFalse($post->hasApprovedCommentWithMoreThan100Likes());
    }

    public function testHasApprovedCommentWithMoreThan100LikesEmptyCollection(): void
    {
        $post = new Post('Empty');

        $this->assertFalse($post->hasApprovedCommentWithMoreThan100Likes());
    }
}