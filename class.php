<?php

abstract class Category{ 
    public abstract function stampaCategoria();
}

class Sport extends Category{
     public  function stampaCategoria(){
        return 'Sport';
     }
}

class News extends Category{
    public  function stampaCategoria(){
        return 'News';
     }
}

class Cronaca extends Category{
    public  function stampaCategoria(){
        return 'Cronaca';
     }
}
 