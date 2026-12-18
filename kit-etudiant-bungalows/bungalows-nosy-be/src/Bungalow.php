<?php

namespace Bungalows;

class Bungalow
{
    public static function checkCapacity($id)
    {
        $db = Base::ouvrir();
        $capacity = $db->query("SELECT capacite FROM bungalow WHERE id = '$id'");
        return $capacity->fetch();
    }
}