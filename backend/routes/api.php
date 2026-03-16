<?php

use App\Http\Controllers\Valami1Controller;
use App\Http\Controllers\Valami2Controller;
use Illuminate\Support\Facades\Route;

# Az itt létrejött végpontok elött mindig ott lessz a /api/

Route::get("/valami1/all",[Valami1Controller::class,"index"]); # Ez egy get-es végpont, az elsö paraméter az hogy hol legyen elérhetö, például itt "localhost:8000/api/valami1/all"
# a második paraméter pedig egy 2 tagu tömb, melybe az 1 tagnak a meghivott controller melyböl funkciót akarsz hívni, a második pedig string formátumban a funkció neve.
Route::get("/valami1/find/{id}",[Valami1Controller::class,"show"]); # Ez egy paraméteres végpont, az {id}-t át fogja adni a show funkciódnak a controllerben.
Route::get("/valami2/withvalami1",[Valami2Controller::class,"show"]); # Ez egy két táblás végpont.
Route::post("/valami1",[Valami1Controller::class,'store']); # Ez egy POST végpont, itt json-t fog visszavárni a body-ba.
Route::put("/valami1/{id}",[Valami1Controller::class,'update']); # Ez egy PUT végpont, itt json-t fog visszavárni a body-ba, illetve paramétert is, hogy mit változtasson.
Route::delete("/valami1/{id}",[Valami1Controller::class,'destroy']); # Ez egy DELETE végpont, itt paramétert vár vissza hogy mit töröljön ki.