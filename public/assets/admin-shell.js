(() => {
    const toggle=document.querySelector('[data-admin-toggle]');
    const sidebar=document.querySelector('#admin-sidebar');
    const backdrop=document.querySelector('[data-admin-backdrop]');
    if(!toggle||!sidebar||!backdrop)return;
    const mobile=()=>window.matchMedia('(max-width: 900px)').matches;
    const close=(restore=false)=>{document.body.classList.remove('admin-drawer-open');toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-label','Open administration menu');sidebar.setAttribute('aria-hidden',mobile()?'true':'false');backdrop.hidden=true;if(restore)toggle.focus();};
    const open=()=>{document.body.classList.add('admin-drawer-open');toggle.setAttribute('aria-expanded','true');toggle.setAttribute('aria-label','Close administration menu');sidebar.setAttribute('aria-hidden','false');backdrop.hidden=false;const first=sidebar.querySelector('a');first?.focus();};
    toggle.addEventListener('click',()=>toggle.getAttribute('aria-expanded')==='true'?close():open());
    backdrop.addEventListener('click',()=>close(true));
    sidebar.addEventListener('click',event=>{if(event.target.closest('a')&&mobile())close();});
    document.addEventListener('keydown',event=>{if(event.key==='Escape'&&toggle.getAttribute('aria-expanded')==='true')close(true);if(event.key==='Tab'&&toggle.getAttribute('aria-expanded')==='true'&&mobile()){const items=[toggle,...sidebar.querySelectorAll('a,button:not([disabled])')];if(event.shiftKey&&document.activeElement===items[0]){event.preventDefault();items.at(-1)?.focus();}else if(!event.shiftKey&&document.activeElement===items.at(-1)){event.preventDefault();items[0]?.focus();}}});
    window.addEventListener('resize',()=>{if(!mobile())close();else sidebar.setAttribute('aria-hidden',toggle.getAttribute('aria-expanded')==='true'?'false':'true');});
    if(mobile())sidebar.setAttribute('aria-hidden','true');
})();
