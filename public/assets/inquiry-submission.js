(() => {
    const form=document.querySelector('[data-inquiry-form]');
    if(!form)return;
    const feedback=document.querySelector('[data-inquiry-feedback]');
    const submit=form.querySelector('button[type="submit"]');
    if(!feedback||!submit)return;
    let sending=false;

    const clearFieldErrors=()=>{
        form.querySelectorAll('.field-error').forEach(node=>node.remove());
        form.querySelectorAll('[aria-invalid="true"]').forEach(node=>node.removeAttribute('aria-invalid'));
    };
    const showErrors=(errors)=>{
        if(!errors||typeof errors!=='object')return;
        Object.entries(errors).forEach(([name,message])=>{
            const field=form.elements.namedItem(name);
            if(!field||!field.closest)return;
            field.setAttribute('aria-invalid','true');
            const label=field.closest('label');
            if(!label)return;
            const hint=document.createElement('small');
            hint.className='field-error';hint.textContent=String(message);label.append(hint);
        });
        const first=form.querySelector('[aria-invalid="true"]');
        first?.focus();
    };
    const showFeedback=(message,success)=>{
        feedback.textContent=message;
        feedback.hidden=false;
        feedback.classList.toggle('inquiry-success',success);
        feedback.classList.toggle('inquiry-alert',!success);
        feedback.setAttribute('role',success?'status':'alert');
        feedback.setAttribute('aria-live',success?'polite':'assertive');
    };

    form.addEventListener('submit',async event=>{
        event.preventDefault();
        if(sending||!form.reportValidity())return;
        sending=true;clearFieldErrors();feedback.hidden=true;
        const originalLabel=submit.textContent;
        submit.disabled=true;submit.setAttribute('aria-busy','true');submit.textContent='Sending enquiry…';
        try{
            const response=await fetch(form.action,{
                method:'POST',credentials:'same-origin',
                headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},
                body:new URLSearchParams(new FormData(form))
            });
            const data=await response.json();
            if(!response.ok||!data.ok){
                if(typeof data.requestToken==='string'){
                    const tokenField=form.elements.namedItem('_inquiry_request_token');
                    if(tokenField)tokenField.value=data.requestToken;
                }
                showFeedback(data.message||'We could not submit your enquiry. Please try again.',false);
                showErrors(data.errors);
                return;
            }
            const reference=data.reference?` Reference: ${data.reference}.`:'';
            showFeedback(`${data.message||'Your enquiry has been received.'}${reference}`,true);
            form.hidden=true;
        }catch(error){
            showFeedback('We could not confirm the submission. Your details are still here; please try again.',false);
        }finally{
            sending=false;submit.disabled=false;submit.removeAttribute('aria-busy');submit.textContent=originalLabel;
        }
    });
})();
