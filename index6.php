<?php

require 'class.php';

class Post{ 
    public $title;
    public $category;
    public $tag;

    public function __construct(string $title, Category $category, Category $tag)
    {
       $this->title = $title;
       $this->category = $category->stampaCategoria();
       $this->tag = $tag->stampaCategoria();
    }

    public function stampaArticolo(){
        echo "L'articolo si chiama:  $this->title, con categoria: $this->category e tag $this->tag";
    }
}

$nuovo_articolo = new Post('Notizie del giorno', new News(), new Cronaca());
 
$nuovo_articolo->stampaArticolo();