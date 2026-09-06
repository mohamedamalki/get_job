import { useNavigate } from "react-router-dom"
import { logout } from "../services/authService"

function Home() {
    const navigate = useNavigate('')
    const handelClick = async() => {
        await logout()
        navigate("/login")
    }
  return (
    <div>
        home
        <button className="border bg-red-600" onClick={handelClick}>Logout</button>
    </div>
  )
}

export default Home
