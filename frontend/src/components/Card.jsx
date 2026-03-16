import { useState } from "react"

const Card = (props) => // Igy irsz egy komponenst, nem function()-nel. Ez fontos. A props az minden átadott adat amit kap a tag-ed.
{
    const [szam,setSzam] = useState(props.szam) // Igy tudsz változot létrehozni frontend-en, mivel az oldal állandoan frissül. Figyeld meg hogy hogy változik az input által, illetve hogy a "szam" a valueja.
    function Update()
    {
        fetch("http://127.0.0.1:8000/api/valami1/"+props.id,{method:"PUT",body:JSON.stringify({szam:szam})}) // ez egy put metodusu fetch, igy tudsz modositani az adatbázisba.
    }
    function Delete() // Tudsz functiont irni a komponensedbe, fontos a meghivási szintaktikája a buttonba.
    {
        fetch("http://127.0.0.1:8000/api/valami1/"+props.id,{method:"DELETE"}) // Ez egy delete metodus-u fetch, igy tudsz delete végpontot kezelni. Az url-be hozzá adod a props.id-t.
    }
    return (
        <article>
            <h1>{props.id}</h1>
            <input type="number" name="szam" id="szam" value={szam} onChange={(e) => {setSzam(e.target.value)}} />
            <button type="button" onClick={() => Delete()}>Törlés</button> 
            <button type="button" onClick={() => Update()}>Mentés</button> 
        </article>
    )
}
export default Card // Igy exportálod a komponensedet, csak igy tudod majd meg hivni más fájlokba. Ez is fontos.