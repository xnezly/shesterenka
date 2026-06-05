document.addEventListener('DOMContentLoaded', ()=>{
    const toast = document.getElementById('toast')
    if (toast){
        setTimeout(()=>{
            toast.className="show"
        }, 10)
        setTimeout(()=>{
            toast.className=""
        }, 3000)
    }
})
