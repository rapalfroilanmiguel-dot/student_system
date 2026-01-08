function validateForm() {
    let name = document.getElementById("full_name").value;
    let course = document.getElementById("course").value;
    let year = document.getElementById("year_level").value;

    if (name === "" || course === "" || year === "") {
        alert("Please fill in all fields.");
        return false;
    }
    return true;
}
