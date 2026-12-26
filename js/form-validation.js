/*
 * DTSS form validation (applies to every form on the site)
 *  - Name field      : max 100 characters, letters/spaces . ' - only
 *  - Phone / mobile  : digits only, exactly 10 digits
 *  - Message textarea: max 500 characters with a live counter (e.g. 180/500)
 *  - Subject / Email / Organisation: sensible max lengths
 * Runs immediately (script is loaded at the end of the page, after the forms),
 * so Parsley picks up the updated rules when it initialises.
 */
(function () {
  'use strict';

  var LIMITS = { name: 100, subject: 150, email: 100, organisation: 100, message: 500 };

  var nameRe;
  try { nameRe = new RegExp("[^\\p{L}\\p{M}\\s.'\\-]", 'gu'); }
  catch (e) { nameRe = /[0-9_@#$%^&*()+=\[\]{}<>\/\\|~`!?;:,"]/g; }

  function each(sel, fn) {
    var list = document.querySelectorAll(sel);
    for (var i = 0; i < list.length; i++) { fn(list[i]); }
  }

  /* ---------- Name: 100 chars ---------- */
  each('input[name="name"]', function (el) {
    el.setAttribute('maxlength', LIMITS.name);
    el.setAttribute('autocomplete', 'name');
    el.addEventListener('input', function () {
      var v = el.value.replace(nameRe, '').replace(/^\s+/, '');
      if (v.length > LIMITS.name) { v = v.slice(0, LIMITS.name); }
      if (v !== el.value) { el.value = v; }
    });
  });

  /* ---------- Phone: digits only, exactly 10 ---------- */
  each('input[name="phone"], input[name="mobile_no"]', function (el) {
    el.setAttribute('type', 'tel');
    el.setAttribute('inputmode', 'numeric');
    el.setAttribute('maxlength', 10);
    el.setAttribute('minlength', 10);
    el.setAttribute('pattern', '[0-9]{10}');
    el.setAttribute('title', 'Please enter exactly 10 digits (numbers only)');
    el.setAttribute('autocomplete', 'tel-national');
    el.setAttribute('data-parsley-pattern', '^[0-9]{10}$');
    el.setAttribute('data-parsley-pattern-message', 'Please enter a valid 10 digit mobile number');
    el.setAttribute('data-parsley-minlength', 10);
    el.setAttribute('data-parsley-maxlength', 10);
    el.setAttribute('data-parsley-minlength-message', 'Mobile number must be 10 digits');
    el.setAttribute('data-parsley-maxlength-message', 'Mobile number must be 10 digits');

    el.addEventListener('input', function () {
      var d = el.value.replace(/\D+/g, '');
      // pasted numbers like +91XXXXXXXXXX or 0XXXXXXXXXX
      if (d.length === 12 && d.indexOf('91') === 0) { d = d.slice(2); }
      else if (d.length === 11 && d.charAt(0) === '0') { d = d.slice(1); }
      d = d.slice(0, 10);
      if (d !== el.value) { el.value = d; }
    });
    el.addEventListener('keypress', function (e) {
      if (e.ctrlKey || e.metaKey || e.which === 0 || e.which < 32) { return; }
      if (!/[0-9]/.test(String.fromCharCode(e.which))) { e.preventDefault(); }
    });
  });

  /* ---------- Other length limits ---------- */
  each('input[name="subject"]', function (el) { el.setAttribute('maxlength', LIMITS.subject); });
  each('input[name="email"]', function (el) { el.setAttribute('maxlength', LIMITS.email); });
  each('input[name="organisation_name"], input[name="organization_name"]', function (el) {
    el.setAttribute('maxlength', LIMITS.organisation);
  });

  /* ---------- Message: 500 chars + live counter ---------- */
  each('textarea[name="message"]', function (el) {
    var max = LIMITS.message;
    el.setAttribute('maxlength', max);
    el.setAttribute('data-parsley-maxlength', max);

    var counter = document.createElement('div');
    counter.className = 'char-counter';
    counter.setAttribute('aria-live', 'polite');
    counter.style.cssText = 'text-align:right;font-size:12px;color:#777;margin:4px 0 12px;';
    el.parentNode.insertBefore(counter, el.nextSibling);

    function update() {
      if (el.value.length > max) { el.value = el.value.slice(0, max); }
      counter.textContent = el.value.length + '/' + max;
      counter.style.color = el.value.length >= max ? '#d9534f' : '#777';
    }
    el.addEventListener('input', update);
    el.addEventListener('paste', function () { setTimeout(update, 0); });
    update();
  });
})();
