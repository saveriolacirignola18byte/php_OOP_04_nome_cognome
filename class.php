<?php

abstract class Category
{
    abstract public function getMyCategory();
}

class Attualita extends Category
{
    public function getMyCategory()
    {
        echo "Categoria: Attualità" . PHP_EOL;
    }
}

class Sport extends Category
{
    public function getMyCategory()
    {
        echo "Categoria: Sport" . PHP_EOL;
    }
}

class Gossip extends Category
{
    public function getMyCategory()
    {
        echo "Categoria: Gossip" . PHP_EOL;
    }
}

class Storia extends Category
{
    public function getMyCategory()
    {
        echo "Categoria: Storia" . PHP_EOL;
    }
}