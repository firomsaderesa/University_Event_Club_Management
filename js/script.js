document.addEventListener("DOMContentLoaded", function () {
  var form = document.getElementById("registerForm");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    var pass = form.querySelector('[name="password"]').value;
    var confirm = form.querySelector('[name="confirm_password"]').value;

    if (pass.length < 6) {
      alert("Password must be at least 6 characters.");
      e.preventDefault();
    } else if (pass !== confirm) {
      alert("Passwords do not match.");
      e.preventDefault();
    }
  });
});