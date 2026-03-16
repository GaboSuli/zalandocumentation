<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class valami1 extends Model
{
    protected $table = "valami1"; # Igy adod meg hogy mi a tábládnak a neve
    public $timestamps = false; # Igy kell kikapcsolnod a timestamp-eket, hogy ha database first a feladat
}
