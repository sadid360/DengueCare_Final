function nameCheck() {
    let nametext = document.getElementById("fullname").value.trim();
    let namePattern = /^(?=.*[A-Za-z])[A-Za-z ]+$/;
    if (nametext == "" || nametext.length < 3 || nametext.length > 150) {
        document.getElementById("nameerror").innerHTML = "Use 3 to 150 letters and spaces for the name.";
        return false;
    } else if (!namePattern.test(nametext)) {
        document.getElementById("nameerror").innerHTML = "Name should contain only letters and spaces";
        return false;
    } else {
        document.getElementById("nameerror").innerHTML = "";
        return true;
    }
}

function genderCheck() {
    let male = document.getElementById("male").checked;
    let female = document.getElementById("female").checked;
    let other = document.getElementById("other").checked;

    if (male == false && female == false && other == false) {
        document.getElementById("gendererror").innerHTML = "Please select your gender";
        return false;
    } else {
        document.getElementById("gendererror").innerHTML = "";
        return true;
    }
}

function emailCheck() {
    let emailtext = document.getElementById("email").value.trim();
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (emailtext == "") {
        document.getElementById("emailerror").innerHTML = "Email cannot be empty";
        return false;
    } else if (!emailPattern.test(emailtext)) {
        document.getElementById("emailerror").innerHTML = "Enter a valid email address";
        return false;
    } else {
        document.getElementById("emailerror").innerHTML = "";
        return true;
    }
}

function phoneCheck() {
    let phonetext = document.getElementById("phone").value.trim();
    let phonePattern = /^01[3-9][0-9]{8}$/;

    if (phonetext == "") {
        document.getElementById("phoneerror").innerHTML = "Phone number cannot be empty";
        return false;
    } else if (!phonePattern.test(phonetext)) {
        document.getElementById("phoneerror").innerHTML = "Enter a valid 11-digit phone number";
        return false;
    } else {
        document.getElementById("phoneerror").innerHTML = "";
        return true;
    }
}

function addressCheck() {
    let address = document.getElementById("address").value.trim();
    if (byteLength(address) < 5) {
        document.getElementById("addresserror").innerHTML = "Enter your present address.";
        return false;
    }
    document.getElementById("addresserror").innerHTML = "";
    return true;
}

function designationCheck() {
    let desigtext = document.getElementById("designation").value;
    if (desigtext == "") {
        document.getElementById("designationerror").innerHTML = "Please select your designation";
        return false;
    } else {
        document.getElementById("designationerror").innerHTML = "";
        return true;
    }
}

function organizationCheck() {
    let orgtext = document.getElementById("organization").value.trim();

    if (orgtext == "") {
        document.getElementById("organizationerror").innerHTML = "Organization name cannot be empty";
        return false;
    } else if (byteLength(orgtext)>150) {
        document.getElementById("organizationerror").innerHTML = "Maximum length is 150 characters.";
        return false;
    } else {
        document.getElementById("organizationerror").innerHTML = "";
        return true;
    }
}

function workeridCheck() {
    let idtext = document.getElementById("workerid").value.trim();
    if (!/^[a-zA-Z0-9]{1,100}$/.test(idtext)) {
        document.getElementById("workeriderror").innerHTML = "Use up to 100 letters or numbers for the employee ID.";
        return false;
    } else {
        document.getElementById("workeriderror").innerHTML = "";
        return true;
    }
}

function educationCheck() {
    let edutext = document.getElementById("education").value.trim();

    if (edutext == "") {
        document.getElementById("educationerror").innerHTML = "Education or training cannot be empty";
        return false;
    } else if (byteLength(edutext)>150) {
        document.getElementById("educationerror").innerHTML = "Maximum length is 150 characters.";
        return false;
    } else {
        document.getElementById("educationerror").innerHTML = "";
        return true;
    }
}

function experienceCheck() {
    let exptext = document.getElementById("experience").value;
    if (!validNumber(exptext,50)) {
        document.getElementById("experienceerror").innerHTML = "Experience must be between 0 and 50 years";
        return false;
    } else {
        document.getElementById("experienceerror").innerHTML = "";
        return true;
    }
}

function divisionCheck() {
    let divtext = document.getElementById("division").value;
    if (divtext == "") {
        document.getElementById("divisionerror").innerHTML = "Please select your division";
        return false;
    } else {
        document.getElementById("divisionerror").innerHTML = "";
        return true;
    }
}

function districtCheck() {
    let disttext = document.getElementById("district").value.trim();
    let distPattern = /^[A-Za-z ]+$/;

    if (disttext == "" || byteLength(disttext)>100) {
        document.getElementById("districterror").innerHTML = "Enter a district up to 100 bytes.";
        return false;
    } else if (!distPattern.test(disttext)) {
        document.getElementById("districterror").innerHTML = "District should contain only letters";
        return false;
    } else {
        document.getElementById("districterror").innerHTML = "";
        return true;
    }
}

function areaCheck() {
    let areatext = document.getElementById("area").value.trim();
    if (areatext == "" || byteLength(areatext)>150) {
        document.getElementById("areaerror").innerHTML = "Enter an area up to 150 bytes.";
        return false;
    } else {
        document.getElementById("areaerror").innerHTML = "";
        return true;
    }
}

function usernameCheck() {
    let usertext = document.getElementById("username").value.trim();
    let userPattern = /^[A-Za-z0-9]+$/;

    if (usertext == "" || usertext.length < 4 || usertext.length > 60) {
        document.getElementById("usernameerror").innerHTML = "Username must contain 4 to 60 characters";
        return false;
    } else if (!userPattern.test(usertext)) {
        document.getElementById("usernameerror").innerHTML = "Username must use letters and numbers only";
        return false;
    } else {
        document.getElementById("usernameerror").innerHTML = "";
        return true;
    }
}

function passwordCheck() {
    let password = document.getElementById("password").value;
    let message = passwordMessage(password);
    if (message == "" && (!/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9]/.test(password))) {
        message = "Include an uppercase letter, a lowercase letter and a number.";
    }
    if (message == "" && !/[!@#$%^&*]/.test(password)) {
        message = "Include a symbol (!@#$%^&*).";
    }
    document.getElementById("passworderror").textContent = message;
    return message == "";
}


function confirmCheck() {
    let passtext = document.getElementById("password").value;
    let confirmtext = document.getElementById("confirm").value;

    if (confirmtext == "") {
        document.getElementById("confirmerror").innerHTML = "Please confirm your password.";
        return false;
    } else if (passtext != confirmtext) {
        document.getElementById("confirmerror").innerHTML = "Passwords do not match.";
        return false;
    } else {
        document.getElementById("confirmerror").innerHTML = "";
        return true;
    }
}

function questionCheck() {
    let questiontext = document.getElementById("question").value;
    if (questiontext == "") {
        document.getElementById("questionerror").innerHTML = "Please select a security question";
        return false;
    } else {
        document.getElementById("questionerror").innerHTML = "";
        return true;
    }
}

function answerCheck() {
    let answertext = document.getElementById("answer").value.trim();
    if (answertext == "" || byteLength(answertext)>72) {
        document.getElementById("answererror").innerHTML = "Enter an answer up to 72 bytes";
        return false;
    } else {
        document.getElementById("answererror").innerHTML = "";
        return true;
    }
}

function agreeCheck() {
    let a = document.getElementById("agree1").checked;
    let b = document.getElementById("agree2").checked;
    let c = document.getElementById("agree3").checked;

    if (a == false || b == false || c == false) {
        document.getElementById("agreeerror").innerHTML = "Please accept all confirmation statements";
        return false;
    } else {
        document.getElementById("agreeerror").innerHTML = "";
        return true;
    }
}

function clearMessages() {
    document.getElementById("nameerror").innerHTML = "";
    document.getElementById("gendererror").innerHTML = "";
    document.getElementById("emailerror").innerHTML = "";
    document.getElementById("phoneerror").innerHTML = "";
    document.getElementById("designationerror").innerHTML = "";
    document.getElementById("organizationerror").innerHTML = "";
    document.getElementById("workeriderror").innerHTML = "";
    document.getElementById("educationerror").innerHTML = "";
    document.getElementById("experienceerror").innerHTML = "";
    document.getElementById("divisionerror").innerHTML = "";
    document.getElementById("districterror").innerHTML = "";
    document.getElementById("areaerror").innerHTML = "";
    document.getElementById("usernameerror").innerHTML = "";
    document.getElementById("passworderror").innerHTML = "";
    document.getElementById("confirmerror").innerHTML = "";
    document.getElementById("questionerror").innerHTML = "";
    document.getElementById("answererror").innerHTML = "";
    document.getElementById("agreeerror").innerHTML = "";
    document.getElementById("success").innerHTML = "";
}
