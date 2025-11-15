function validateForm() {
    clearErrors();
    
    var name = document.getElementById("name").value;
    var email = document.getElementById("email").value;
    var mobile = document.getElementById("mobile").value;
    
    var isValid = true;
    
    var nameIsEmpty = (name == "" || name.trim() == "");
    var nameIsTooShort = (name.length < 3);
    var nameHasInvalidCharacters = !isValidName(name);
    
    if (nameIsEmpty) {
        showError("nameError", "Name is required");
        isValid = false;
    } else if (nameIsTooShort) {
        showError("nameError", "Name must be at least 3 characters");
        isValid = false;
    } else if (nameHasInvalidCharacters) {
        showError("nameError", "Name should contain only letters and spaces");
        isValid = false;
    }
    
    var emailIsEmpty = (email == "" || email.trim() == "");
    var emailIsInvalid = !isValidEmail(email);
    
    if (emailIsEmpty) {
        showError("emailError", "Email is required");
        isValid = false;
    } else if (emailIsInvalid) {
        showError("emailError", "Please enter a valid email address");
        isValid = false;
    }
    
    var mobileIsEmpty = (mobile == "" || mobile.trim() == "");
    var mobileIsInvalid = !isValidMobile(mobile);
    
    if (mobileIsEmpty) {
        showError("mobileError", "Mobile number is required");
        isValid = false;
    } else if (mobileIsInvalid) {
        showError("mobileError", "Please enter a valid 10-digit mobile number");
        isValid = false;
    }
    
    if (isValid) {
        showSuccess();
        return false;
    }
    
    return false;
}

function isValidName(name) {
    var namePattern = /^[a-zA-Z\s]+$/;
    var patternMatches = namePattern.test(name);
    return patternMatches;
}

function isValidEmail(email) {
    var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var patternMatches = emailPattern.test(email);
    return patternMatches;
}

function isValidMobile(mobile) {
    var mobilePattern = /^[0-9]{10}$/;
    var patternMatches = mobilePattern.test(mobile);
    return patternMatches;
}

function showError(elementId, message) {
    var errorElement = document.getElementById(elementId);
    errorElement.textContent = message;
}

function clearErrors() {
    var errors = document.getElementsByClassName("error");
    var i = 0;
    while (i < errors.length) {
        errors[i].textContent = "";
        i++;
    }
    
    var successMessage = document.getElementById("successMessage");
    successMessage.style.display = "none";
}

function showSuccess() {
    var name = document.getElementById("name").value;
    var successMessage = document.getElementById("successMessage");
    var welcomeText = "Registration Successful! Welcome, " + name + "!";
    
    successMessage.textContent = welcomeText;
    successMessage.style.display = "block";
    
    var form = document.getElementById("registrationForm");
    form.reset();
}
