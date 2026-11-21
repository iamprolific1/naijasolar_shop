(() => {
    document.querySelectorAll('form').forEach(form=>form.addEventListener('submit',event=>{
        const submitter=event.submitter;
        if(submitter?.dataset.confirm&&!window.confirm(submitter.dataset.confirm)){event.preventDefault();return;}
        if(!form.reportValidity())return;
        const button=form.querySelector('button[type="submit"]');
        if(!button||button.disabled)return;
        button.dataset.originalText=button.textContent;
        button.textContent=button.dataset.loadingText||'Saving…';
        button.disabled=true;button.setAttribute('aria-busy','true');
    }));
    document.querySelectorAll('[data-image-input]').forEach(input=>input.addEventListener('change',()=>{
        const file=input.files?.[0];const preview=document.querySelector(input.dataset.previewTarget||'');
        if(!file||!preview)return;
        if(preview.dataset.previewUrl)URL.revokeObjectURL(preview.dataset.previewUrl);
        const objectUrl=URL.createObjectURL(file);preview.src=objectUrl;preview.hidden=false;preview.dataset.previewUrl=objectUrl;
    }));
})();
