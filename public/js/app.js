setTimeout(function () {
    document.querySelector("footer").innerHTML += " - Seja bem vindo(a)!";
}, 3000)

function validaForm(form) {
    form.classList.add('was-validated')
    return form.checkValidity()
}
