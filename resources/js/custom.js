// Get Sidebar & Toggle 
const sidebar = document.getElementById('sidebar');  
const openToggle = document.getElementById('openToggle'); 
const closeToggle = document.getElementById('closeToggle'); 

// Toggle Listener
if(openToggle) {
    openToggle.addEventListener('click' , (e) =>  {
        e.preventDefault(); 

        if(sidebar.classList.contains('hidden')) {
            sidebar.classList.remove('animate__fadeOutRight' , 'hidden');  
            sidebar.classList.add('animate__fadeInRight'); 
        }
    })
} 

if(closeToggle) {
    closeToggle.addEventListener('click' , (e) => {
        e.preventDefault(); 
        sidebar.classList.remove('animate__fadeInRight'); 

        sidebar.classList.add('animate__fadeOutRight'); 
        sidebar.addEventListener('animationend' , () => {
            sidebar.classList.add('hidden'); 
        },{once : true}); 
    }); 
} 