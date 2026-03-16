<?php

namespace App\Http\Controllers;

use App\Models\valami2;
use Illuminate\Http\Request;

class Valami2Controller extends Controller
{
    public function index() # Ide irok neked egy egyszerü összekapcsolt lekérést
    {
        $resp = valami2::join("valami1","valami1.id","=","valami2.valami1_id")->select("valami1.szam as Szam","valami2.id")->get(); #itt egy példa a join használatára, ha összekötött táblákkal dolgozol akkor
        # fontos hogy ne igy ird a használt adattagot hogy "nev", hanem ilyenkor már ugy kell hogy "valami1.nev", figyelj hogyha mind a kettö táblába van ugyanolyan nevü adat, akkor "valami1.szam as Szam" al definiálj neki uj nevet a selectben.
        return response($resp);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(valami2 $valami2)
    {
        //
    }

    public function edit(valami2 $valami2)
    {
        //
    }

    public function update(Request $request, valami2 $valami2)
    {
        //
    }

    public function destroy(valami2 $valami2)
    {
        //
    }
}
