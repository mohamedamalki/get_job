import { Outlet, Navigate } from "react-router-dom"

function GuestRoute() {
    const token = localStorage.getItem('access_token')
    if (token) {
        return <Navigate to={'/'} />
    }
  return <Outlet/>
}

export default GuestRoute
