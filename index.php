<?php

require "class.php";

$attualita = new Attualita();
$sport = new Sport();
$gossip = new Gossip();
$storia = new Storia();

$attualita->getMyCategory();
$sport->getMyCategory();
$gossip->getMyCategory();
$storia->getMyCategory();