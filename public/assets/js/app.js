document.addEventListener('DOMContentLoaded',()=>{
 const toggle=document.querySelector('.menu-toggle'),nav=document.querySelector('.main-nav');
 if(toggle&&nav) toggle.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',String(open));});
 const search=document.getElementById('classSearch');
 if(search) search.addEventListener('input',()=>{const q=search.value.toLowerCase().trim();document.querySelectorAll('.searchable').forEach(card=>{card.hidden=!card.dataset.search.includes(q);});});
 document.querySelectorAll('.edit-chef').forEach(btn=>btn.addEventListener('click',()=>{document.getElementById('chef_id').value=btn.dataset.id;document.getElementById('chef_name').value=btn.dataset.name;document.getElementById('chef_specialty').value=btn.dataset.specialty;document.getElementById('chef_bio').value=btn.dataset.bio;document.getElementById('chefForm').scrollIntoView({behavior:'smooth'});}));
 const reset=document.getElementById('chefReset'); if(reset) reset.addEventListener('click',()=>{document.getElementById('chef_id').value='';});
});
