function validateRegister() {

    var email = document.getElementById("email").value;
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;


    if(password.length != 6) {
        alert("Password must be exactly 6 letters");
        return false;
    }

    if(email == password) {
        alert("Email and password must be different");
        return false;
    }

    return true;
}

function submitRegister() {

    if(validateRegister()) {
        document.getElementById("regForm").submit();
    }
}
