(() => {
  const form=document.querySelector('[data-newsletter-form]');if(!form)return;
  const email=form.querySelector('[name="email"]');const button=form.querySelector('button[type="submit"]');const label=form.querySelector('[data-submit-label]');const feedback=form.querySelector('[data-newsletter-feedback]');
  form.addEventListener('submit',async(event)=>{
    event.preventDefault();feedback.textContent='';feedback.classList.remove('is-error');
    if(!email.checkValidity()){email.reportValidity();email.focus();return;}
    button.disabled=true;button.setAttribute('aria-busy','true');label.textContent='Sending…';
    try{const response=await fetch(form.action,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded;charset=UTF-8','Accept':'application/json'},body:new URLSearchParams(new FormData(form))});const data=await response.json();feedback.textContent=data.message||'Please try again.';if(!response.ok||!data.ok)feedback.classList.add('is-error');if(response.ok&&data.ok)form.reset();}
    catch{feedback.textContent='We could not reach the server. Please try again.';feedback.classList.add('is-error');}
    finally{button.disabled=false;button.removeAttribute('aria-busy');label.textContent='Subscribe';}
  });
})();
