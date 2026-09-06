import { useState } from "react"
import { getProfile, register } from "../services/authService"
import { useNavigate } from "react-router-dom"


function Register() {
    const [formData, setFormData] = useState({
        name : "" ,
        email : "" ,
        password : "" ,
        password_confirmation : ""
    })
    const navigate = useNavigate()
    const [user, setUser] = useState(null)
    const [loading, setLoading] = useState(false)
    const [error, setError] = useState("")
    const [message, setMessage] = useState("")
    const handelChange = (e) => {
        const {name, value} =  e.target
        setFormData((prev) => ({
            ...prev ,
            [name] : value
        }))
    }

    const handelSubmit = async (e) => {
        e.preventDefault();
        setError("")
        setMessage("")
        if(formData.password !== formData.password_confirmation) {
            return setError("passwords don't match")
        }
        setLoading(true)
        try {
            await register(formData)
            const profile = await getProfile()
            setUser(profile)
            setMessage('account created successfully')
            setTimeout(()=> {
                navigate('/')
            }, 1200)
        } catch (error) {
            console.log(error.response.data)
            setError(error.response.data.message ?? "Somthing wrong. Please try again")
        } finally {
            setLoading(false)
        }
    }
  return (
    <div className="min-h-screen flex items-center justify-center">
        <form className="flex flex-col gap-5 w-full max-w-md " onSubmit={handelSubmit}>
            <h1 className="flex justify-center font-bold text-4xl">GetJob</h1>
            {error.length > 0 ? <h1>{error}</h1> : ""}
            {message.length > 0 ? <h1>{message}</h1> : ""}
            <input className="p-4 border" type="text" name="name" placeholder="full name" value={formData.name} onChange={handelChange}/>
            <input className="p-4 border" type="text" name="email" placeholder="email" value={formData.email} onChange={handelChange}/>
            <input className="p-4 border" type="password" name="password" placeholder="password" value={formData.password} onChange={handelChange}/>
            <input className="p-4 border" type="password" name="password_confirmation" placeholder="confirm_password" value={formData.password_confirmation} onChange={handelChange}/>
            <button type="submit" className="p-3 border border-b-amber-900 bg-amber-700">Create Account</button>
        </form>
        {loading ? <h1 className="text-5xl font-bold">Loading...</h1> : ""}

    </div>
  )
}

export default Register
