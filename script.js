document.getElementById("feedbackForm").addEventListener("submit", function(e) {
    let s = document.querySelector("select[name='service']").value;
    let r = document.querySelector("select[name='rating']").value;
    if (s === "" || r === "") e.preventDefault();
});
