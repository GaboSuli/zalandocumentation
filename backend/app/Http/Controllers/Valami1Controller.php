<?php

namespace App\Http\Controllers;

use App\Models\valami1;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class Valami1Controller extends Controller
{
    public function index() # Hogy ha szelekció nélkül kér valamit a végpont, ide ird.
    {
        $resp = valami1::all(); # Igy kapod meg a valami1 táblának összes adatát
        return response($resp,200); # Igy adod meg hogy mit küldjün vissza a végpont,
        # a response()-ba 2 paraméter tud menni, az elsö hogy milyen adatot akarsz vissza adni, legnagyobb eséllyel json-t, a második paraméter pedig a html státuszkód.
    }

    public function create()
    {
        //
    }

    public function store(Request $request) # Ide irj olyan funkciót amivel adatokat akarsz rögziteni
    {
        $validator = Validator::make($request->all(), # Az importoknál legfelül figyelj hogy a helyes Validator legyen importálva.
        [
            # "id" => "required|unique:valami1,id" Ez csak akkor kell hogy ha az elsödleges kulcs nem auto increment, a unique paraméter nézi hogy ilyen kulcs még nem létezik e.
            "nev" => 'required|string', # A required azt jelenti hogy kötelezö meg adni.
            "szam" => 'required|numeric',
            "valamikor" => 'required|date'
        ]);
        if ($validator->fails()) # Igy nézed meg hogy az adatok megfelelöek e a validátornak.
        {
            return response(["errors"=>$validator->errors()->toArray()],400);
        }
        $newRec = new valami1(); # Igy hozol létre uj adatot
        $newRec->nev = $request->nev;
        $newRec->szam = $request->szam;
        $newRec->valamikor = $request->valamikor; # Igy definiálod hozzá az adatokat.
        $newRec->save(); # Igy mented le.
        return response(["message"=>"sikeres mentés"],201); # Illö vissza adni ilyenkor is response-t.
    }

    public function show(string $id) # Hogy ha kell paraméter a végpontodba, akkor ide ird a funkciót, a végpontba megadott paraméter ennek a funkciónak a paraméterbe fog menni. Figyelj hogy ne ird 2 külön dologra öket.
    {
        $resp = valami1::find($id)->get(); # Igy könnyü megtalálni minden ilyen id-jüt, de ha más az elsödleges kulcs sql-ben, akkor pedig:
        $resp1 = valami1::where("id","=",$id)->get(); # Ez egy példája az sql parancs épitönek. Nem csak where funkciója van a modellednek, hanem többnyire minden más ami kellene neked egy sql lekérésben, pl a join.
        if (empty($resp)) # Igy tudod megnézni hogy üres-e amit visszakaptál az adatbázistol.
        {
            return response(["message"=>"nincs ilyen adat"],404);
        }
        return response($resp); # Hogy ha nem adsz meg státuszkódot, akkor 200 az alap.
    }

    public function edit(valami1 $valami1)
    {
        //
    }

    public function update(Request $request, string $id) # Ez az adat modosito funkciókra van.
    {
        $valami1 = valami1::find($id)->first(); # Megkeresed itt a változtatni való adatot.
        if (empty($valami1)) # Meg nézed létezik-e.
        {
            return response(["message"=>"nincs ilyen adat"],404);
        }
        $validator = Validator::make($request->all(), # Kivettem itt a required-et
        [
            "nev" => 'string', 
            "szam" => 'numeric',
            "valamikor" => 'date'
        ]);
        if ($validator->fails()) # Még mindig fontos megnézni, hogy jó formátumokba legyenek az adatok.
        {
            return response(["errors"=>$validator->errors()->toArray()],400);
        }
        if (!empty($request->nev)) # Igy kezeled hogy kell-e vagy nem módositani valamit.
        {
            $valami1->nev = $request->nev;
        }
        if (!empty($request->szam)) # Igy kezeled hogy kell-e vagy nem módositani valamit.
        {
            $valami1->szam = $request->szam;
        }
        if (!empty($request->valamikor)) # Igy kezeled hogy kell-e vagy nem módositani valamit.
        {
            $valami1->valamikor = $request->valamikor;
        }
        $valami1->save(); # Még mindig kell menteni.
        return response(["message"=>"sikeres mentés"],201); # Illö vissza adni ilyenkor is response-t.
    }

    public function destroy(string $id)
    {
        $valami1 = valami1::find($id)->first(); # Megkeresed itt a kitörölni való adatot.
        if (empty($valami1)) # Meg nézed létezik-e.
        {
            return response(["message"=>"nincs ilyen adat"],404);
        }
        $valami1->delete(); # Le töröljük az adatot.
        return response(["message"=>"sikeres mentés"],201); # Illö vissza adni ilyenkor is response-t.
    }
}
