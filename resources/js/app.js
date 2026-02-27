import './bootstrap';
function validasilogin(event) {
    event.preventDefault();

    let user = document.getElementById("username").value;
    let pass = document.getElementById("password").value;
    if (user === "admin") {
        if (pass === "1234") {
            alert("Selamat, anda telah login!");
        } else {
            alert("Password salah");
        }
    } else { 
        alert("Pastikan username dan password benar");
    }
}
