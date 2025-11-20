/* Simple JS for the splash screen: button handlers, accessibility, small animations */
(function(){
    'use strict';

    function qs(sel, ctx){ return (ctx||document).querySelector(sel); }
    function qsa(sel, ctx){ return Array.from((ctx||document).querySelectorAll(sel)); }

    const signInBtn = qs('.js-signin');
    const signUpBtn = qs('.js-signup');
    const logo = qs('.logo-circle');

    // Small bounce animation on load
    function bounceLogo(){
        if(!logo) return;
        logo.classList.add('bounce');
        setTimeout(()=> logo.classList.remove('bounce'), 600);
    }

    // Attach handlers if present
    if(signInBtn){
        signInBtn.addEventListener('click', function(e){
            e.preventDefault();
            // perform subtle press animation
            signInBtn.disabled = true;
            signInBtn.style.opacity = '0.92';
            setTimeout(()=>{
                // Navigate to login route - update as needed for your app
                window.location.href = '/login';
            }, 180);
        });
    }

    if(signUpBtn){
        signUpBtn.addEventListener('click', function(e){
            e.preventDefault();
            signUpBtn.disabled = true;
            signUpBtn.style.opacity = '0.92';
            setTimeout(()=>{
                // Navigate to register route - update as needed for your app
                window.location.href = '/register';
            }, 180);
        });
    }

    // Keyboard accessibility: Enter on focused button triggers click
    qsa('.splash-btn').forEach(btn => {
        btn.addEventListener('keydown', function(e){
            if(e.key === 'Enter' || e.key === ' '){
                e.preventDefault();
                btn.click();
            }
        });
    });

    // Small visibility optimization for reduced-motion users
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if(!prefersReduced){
        window.addEventListener('load', bounceLogo);
    }

    // Expose a small API if needed
    window.__splash = { bounceLogo };

})();
