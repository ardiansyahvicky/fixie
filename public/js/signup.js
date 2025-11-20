document.addEventListener('DOMContentLoaded', function () {
  // Toggle password visibility buttons
  document.querySelectorAll('.toggle').forEach(function(btn){
    btn.addEventListener('click', function(e){
      var target = document.querySelector(this.getAttribute('data-target'));
      if(!target) return;
      if(target.type === 'password'){
        target.type = 'text';
        this.setAttribute('aria-pressed','true');
      } else {
        target.type = 'password';
        this.setAttribute('aria-pressed','false');
      }
    });
  });

  // Demo submit handler (since backend registration may not be implemented)
  var form = document.getElementById('signupForm');
  if(form){
    form.addEventListener('submit', function(e){
      // Basic client-side check: password match
      var p = document.getElementById('password');
      var c = document.getElementById('password_confirmation');
      if(p && c && p.value !== c.value){
        e.preventDefault();
        alert('Password dan konfirmasi tidak sama.');
        return;
      }
      // allow normal form submission to the server
    });
  }
});
