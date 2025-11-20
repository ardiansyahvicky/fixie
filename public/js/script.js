// public/js/script.js
// Safe handlers for Sign In / Sign Up buttons
(function(){
  'use strict';

  function safeBindById(id, handler){
    try{
      var el = document.getElementById(id);
      if(el) el.addEventListener('click', handler);
    }catch(e){ console && console.warn && console.warn('bindById error', e); }
  }

  function safeBindAll(selector, handler){
    try{
      var els = document.querySelectorAll(selector);
      if(els && els.length){ els.forEach(function(node){ node.addEventListener('click', handler); }); }
    }catch(e){ console && console.warn && console.warn('bindAll error', e); }
  }

  var goToSignIn = function(e){
    e && e.preventDefault && e.preventDefault();
    alert('Menuju halaman Sign In...');
    // navigate to the real sign-in page
    window.location.href = '/signin';
  };

  var goToSignUp = function(e){
    e && e.preventDefault && e.preventDefault();
    alert('Menuju halaman Sign Up...');
    // navigate to the sign-up page
    window.location.href = '/signup';
  };

  // Try binding by IDs first (signIn, signUp)
  safeBindById('signIn', goToSignIn);
  safeBindById('signUp', goToSignUp);

  // Fallback: bind any elements with classes .js-signin / .js-signup
  safeBindAll('.js-signin', goToSignIn);
  safeBindAll('.js-signup', goToSignUp);

})();
