/* Client-side validation (the server validates again: never trust the browser alone). */
(function () {
  'use strict';

  function mark(input, ok) {
    input.classList.toggle('is-invalid', !ok);
    return ok;
  }

  // Register form
  var reg = document.getElementById('registerForm');
  if (reg) {
    reg.addEventListener('submit', function (ev) {
      var ok = true;
      var name = reg.elements['name'].value.trim(), email = reg.elements['email'].value.trim();
      var pw = reg.elements['password'].value, cf = reg.elements['confirm_password'].value;
      ok = mark(reg.elements['name'], name.length >= 3 && name.length <= 100) && ok;
      ok = mark(reg.elements['email'], /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) && ok;
      ok = mark(reg.elements['password'], pw.length >= 8 && /[A-Za-z]/.test(pw) && /\d/.test(pw)) && ok;
      ok = mark(reg.elements['confirm_password'], pw === cf && cf !== '') && ok;
      if (!ok) ev.preventDefault();
    });
  }

  // Login form
  var login = document.getElementById('loginForm');
  if (login) {
    login.addEventListener('submit', function (ev) {
      var ok = true;
      ok = mark(login.elements['email'], /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(login.elements['email'].value.trim())) && ok;
      ok = mark(login.elements['password'], login.elements['password'].value !== '') && ok;
      if (!ok) ev.preventDefault();
    });
  }

  // Complaint form
  var cf = document.getElementById('complaintForm');
  if (cf) {
    var desc = cf.elements['description'], counter = document.getElementById('descCount');
    function updateCount() { if (counter) counter.textContent = desc.value.length + ' / 2000'; }
    desc.addEventListener('input', updateCount); updateCount();

    cf.addEventListener('submit', function (ev) {
      var ok = true;
      ok = mark(cf.elements['category_id'], cf.elements['category_id'].value !== '') && ok;
      var t = cf.elements['title'].value.trim().length;
      ok = mark(cf.elements['title'], t >= 5 && t <= 150) && ok;
      var d = desc.value.trim().length;
      ok = mark(desc, d >= 15 && d <= 2000) && ok;
      if (!ok) ev.preventDefault();
    });
  }

  // Confirm before saving a status change
  var st = document.getElementById('statusForm');
  if (st) {
    st.addEventListener('submit', function (ev) {
      if (!window.confirm('Save the new status for this complaint?')) ev.preventDefault();
    });
  }
})();
