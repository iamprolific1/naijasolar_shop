(() => {
    const overlay=document.querySelector('#site-loader');
    if(!overlay)return;
    let pendingTimer=null;
    let safetyTimer=null;
    const hide=()=>{clearTimeout(pendingTimer);clearTimeout(safetyTimer);overlay.classList.remove('is-visible');overlay.hidden=true;overlay.setAttribute('aria-hidden','true');};
    const show=()=>{overlay.hidden=false;overlay.setAttribute('aria-hidden','false');requestAnimationFrame(()=>overlay.classList.add('is-visible'));clearTimeout(safetyTimer);safetyTimer=setTimeout(hide,8000);};
    const schedule=()=>{clearTimeout(pendingTimer);pendingTimer=setTimeout(show,100);};
    if(document.readyState!=='complete'){
        schedule();
        window.addEventListener('load',hide,{once:true});
    }
    document.addEventListener('click',event=>{
        if(event.defaultPrevented||event.button!==0||event.metaKey||event.ctrlKey||event.shiftKey||event.altKey)return;
        if(!(event.target instanceof Element))return;
        const link=event.target.closest('a[href]');
        if(!link||link.hasAttribute('download')||link.target&&link.target!=='_self'||link.closest('[data-no-page-loader]'))return;
        let destination;try{destination=new URL(link.href,location.href);}catch{return;}
        if(destination.origin!==location.origin||destination.protocol!=='http:'&&destination.protocol!=='https:'||destination.hash&&destination.pathname===location.pathname&&destination.search===location.search)return;
        if(destination.pathname===location.pathname&&destination.search===location.search)return;
        schedule();
    });
    document.addEventListener('submit',event=>{
        const form=event.target;
        if(!(form instanceof HTMLFormElement)||form.dataset.newsletterForm!==undefined||form.dataset.inquiryForm!==undefined||form.method.toLowerCase()==='get'||form.target&&form.target!=='_self'||form.dataset.noPageLoader!==undefined)return;
        if(event.defaultPrevented||!form.reportValidity())return;
        schedule();
    },true);
    window.addEventListener('pagehide',()=>clearTimeout(pendingTimer));
    window.addEventListener('pageshow',hide);
})();
