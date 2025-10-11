$(document).ready(function () {
  $("#applicationForm").on("submit", function (e) {
    const name = $("#name").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const course = $("#course").val();
    
    if (!name || !email || !phone || !course) {
      alert("Please fill in all required fields.");
      e.preventDefault();
    } else if (!/^[0-9]{7,15}$/.test(phone)) {
      alert("Enter a valid phone number (7-15 digits).");
      e.preventDefault();
    }
  });
});
