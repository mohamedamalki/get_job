import {Link} from 'react-router-dom'

function NotFoundPage() {
  return (
    <div className="flex items-center justify-center w-full min-h-screen">
        <div className='flex flex-col gap-5'>
            <h1 className="font-bold text-5xl">404 Page Not Found</h1>
            <Link to={'/'} className='flex justify-center border bg-amber-700' >Go Home</Link>
        </div>
    </div>
  )
}

export default NotFoundPage
