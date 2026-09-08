import { useState } from "react"
import { Link, useNavigate } from "react-router-dom"
import {login, getProfile} from "../services/authService"


function Login() {
    const [formData, setFormData] = useState({
        email : "",
        password : ""
    })
    const [loading , setLoading] = useState(false)
    const [error , setError] = useState("")
    const navigate = useNavigate()
    const handelChange = (e) => {
        const {value , name} = e.target
        setFormData((prev)=> ({
            ...prev,
            [name] : value
        }))
    }
    const handelSubmit = async(e) => {
        e.preventDefault()
        setLoading(true)
        try {
            await login(formData)
            const profile = await getProfile(formData)
                navigate('/')
        } catch (error) {
            setError(error.response.data.message) || "Somthing went wronge"
        } finally {
            setLoading(false)
        }
    }
  return (
    <div className="min-h-screen flex items-center justify-center">
        {loading ? <h1 className="font-bold text-5xl">Loading...</h1> :
        <form className="flex flex-col gap-5 w-full max-w-md border p-10 " onSubmit={handelSubmit}>
            <h1 className="flex justify-center font-bold text-4xl">GetJob</h1>
            {error && <p>{error}</p>}
            <input className="p-4 border" type="text" placeholder="email" name="email" value={formData.email} onChange={handelChange}/>
            <input className="p-4 border" type="password" placeholder="password" name="password" value={formData.password} onChange={handelChange}/>
            <button type="submit" className="border bg-amber-700 p-3">Login in</button>
            <Link to={'/register'} >sign up</Link>
        </form>
        }
    </div>
  )
}
export default Login
