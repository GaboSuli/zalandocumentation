import { useEffect, useState } from "react";
import Layout from "../components/Layout";
import Card from "../components/Card";

function Home() // Az oldalakat function-nel ird.
{
    const [data,setData] = useState(null)
    useEffect(()=> // az useEffect-tel tudsz egy funkciot kötni egy adathoz, hogy mindig lefusson amikor le van kérve az adat 
    {
        fetch("http://127.0.0.1:8000/api/valami1/all").then(res=>res.json()).then(resjs=>setData(resjs)).catch(console.error) 
    },[data])
    if (data === null)
    {
        return <p>adatok keresese</p>
    }
    return (<Layout>
        {data.map((row)=>{return <Card key={row.id} id={row.id} szam={row.szam}></Card>})}
    </Layout>)
}
export default Home