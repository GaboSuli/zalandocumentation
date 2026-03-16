import { useState } from "react";
import Layout from "../components/Layout";

function NewData() 
{
    const [nev,setNev] = useState("")
    const [szam,setSzam] = useState(1)
    const [date,setDate] = useState(Date.now)
    function Save()
    {
        fetch("http://127.0.0.1:8000/api/valami1",{method:"POST",body:JSON.stringify({"nev":nev,"szam":szam,"valamikor":date})}).catch(console.error)
    }
    return (<Layout>
        <article>
            <input type="text" name="nev" id="nev" value={nev} onChange={(e) => setNev(e.target.value)}/> Név <br />
            <input type="number" name="szam" id="szam" value={szam} onChange={(e) => setSzam(e.target.value)}/> Szám <br />
            <input type="date" name="date" id="date" value={date} onChange={(e) => setDate(e.target.value)} /> Dátum
            <button type="button" onClick={() => Save()}>Mentés</button>
        </article>
    </Layout>)
}
export default NewData