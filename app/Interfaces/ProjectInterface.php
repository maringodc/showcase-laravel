<?php

namespace App\Interfaces;

interface ProjectInterface
{
    public string $title { get; set; }

    public string $description { get; set; }

    public string $image { get; set; }

    public bool $visibility { get; set; }

}
