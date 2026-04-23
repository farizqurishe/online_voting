/* ================================
   Online Voting System - script.js
   ================================ */

/* Confirm before submitting vote */
function validateVote() {
    let candidates = document.getElementsByName("candidate");
    let isChecked = false;

    for (let i = 0; i < candidates.length; i++) {
        if (candidates[i].checked) {
            isChecked = true;
            break;
        }
    }

    if (!isChecked) {
        alert("Please select a candidate before voting.");
        return false;
    }

    return confirm("Are you sure you want to submit your vote?");
}

/* Simple form validation for registration */
function validateRegister() {
    let name = document.getElementById("name").value;
    let roll = document.getElementById("roll").value;
    let password = document.getElementById("password").value;

    if (name === "" || roll === "" || password === "") {
        alert("All fields are required!");
        return false;
    }

    if (password.length < 4) {
        alert("Password must be at least 4 characters long.");
        return false;
    }

    return true;
}

/* Simple form validation for login */
function validateLogin() {
    let roll = document.getElementById("roll").value;
    let password = document.getElementById("password").value;

    if (roll === "" || password === "") {
        alert("Please enter Roll Number and Password.");
        return false;
    }

    return true;
}
