
import { BrowserRouter, Route, Routes } from 'react-router-dom'
import './App.css'
import Home from './pages/Home'
import NewData from './pages/NewData'
function App() {
        // Igy definiálsz több oldalt a react-router-dom modullal.
    return (
        <BrowserRouter>
            <Routes>
                <Route path='/' element={<Home/>}/> 
                <Route path='/newData' element={<NewData/>}/> 
            </Routes>
        </BrowserRouter>)
}

export default App
