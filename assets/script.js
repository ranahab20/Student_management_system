   function closeSideBar(){
        const sidebar=document.querySelector('.sidebar')
        sidebar.style.display='none';
      }
      function showSideBar(){
        const sidebar=document.querySelector('.sidebar')
        sidebar.style.display='block';
      }

/*form validation*/
function validateForm(){
  let e =document.getElementById('email').value;
  let p=document.getElementById('pass').value;
  if(e ===""){
    alert('Please, enter your email');
    Event.preventDefault();
  }
  if(p.length<8){
    alert('input is lower than 8')
    Event.preventDefault();
  }
  return; 
}

