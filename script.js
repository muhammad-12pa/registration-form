$(function () {
  $("#reg").on("submit", function (e) {
    var dob = new Date($("[name=dob]").val());
    if (dob > new Date()) {
      e.preventDefault();
      $("#error").text("Date of birth cannot be in the future.");
    }
  });
});
