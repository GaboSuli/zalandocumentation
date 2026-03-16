const Layout = ({children}) =>
{
    return (<>
    <header>
        Ez egy header <br />
        <a href="/">Föoldal</a> <br />
        <a href="/newData">Uj adat</a>
    </header>
    <main>
        {children}
    </main>
    <footer>
        Ez egy footer
    </footer>
    </>)
}
export default Layout // A layout arra fontos hogy legyen uniform kinézete a weboldaladnak.