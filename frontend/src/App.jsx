import { Routes, Route } from "react-router-dom"
import Login from "./pages/Login"
import Register from "./pages/Register"
import Home from "./pages/Home"
import ProtectedRoute from "./components/ProtectedRoute"
import GuestRoute from "./components/GuestRoute"
import NotFoundPage from "./pages/NotFoundPage"


function App() {


  return (
    <Routes>
        <Route element = {<ProtectedRoute/>}>
            <Route path="/" element = {<Home/>}/>
        </Route>
        <Route element = {<GuestRoute/>}>
            <Route path="/login" element = {<Login/>}/>
            <Route path="/register" element = {<Register/>}/>
        </Route>
        <Route path="*" element = {<NotFoundPage/>}/>
    </Routes>
  )
}

export default App
