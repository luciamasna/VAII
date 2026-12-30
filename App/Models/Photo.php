<?php

namespace App\Models;

use Framework\Core\Model;

class Photo extends Model
{
    protected ?int $id = null;
    protected string $picture = '';

    protected string $description = '';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPicture(): string
    {
        return $this->picture;
    }

    public function setPicture(string $picture): void
    {
        $this->picture = $picture;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
}