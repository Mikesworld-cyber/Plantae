document.addEventListener("DOMContentLoaded", () => {
    console.log("La aplicación Whiz Cyber ha cargado.");
     const user = getUser();
    
    const btnLogin = document.getElementById("btnLogin");

    const btnLogout = document.getElementById("btnLogout");

    if (user) {
        // Usuario logeado
        btnLogin.style.display = "none";
        
        btnLogout.style.display = "inline-block";
    } else {
        // Usuario NO logeado
        btnLogout.style.display = "none";
        btnLogin.style.display = "inline-block";
        
    }

const botonesContratar = document.querySelectorAll('.contratar-btn');

botonesContratar.forEach(boton => {
    boton.addEventListener('click', function(e) {
        e.preventDefault();
        if(user){
        const paqueteData = {
            id: this.dataset.injertoId,
            nombre: this.dataset.injertoNombre,
            precio: parseFloat(this.dataset.injertoPrecio),
            stock: parseInt(this.dataset.injertoStock)
        };

        mostrarModalContrato(paqueteData);}
        else{
            alert('Inicie sesion, :)');
        }
    });
});
const modal = new bootstrap.Modal(document.getElementById("modalPedido"));

function mostrarModalContrato(item) {

    document.getElementById("pedido_id").value = item.id;
    document.getElementById("pedido_nombre").value = item.nombre;
    document.getElementById("pedido_precio").value = "$" + item.precio.toFixed(2);
    document.getElementById("pedido_stock").value = item.stock;
    document.getElementById("pedido_total").value = "—";

    const cantidadInput = document.getElementById("pedido_cantidad");
    const mensajeStock = document.getElementById("mensajeStock");
    const btnConfirmar = document.getElementById("btnConfirmarPedido");
btnConfirmar.disabled = true;
    cantidadInput.value = "";

    cantidadInput.addEventListener("input", () => {
        const cant = parseInt(cantidadInput.value);

        if (isNaN(cant) || cant < 1 || cant > item.stock) {
            mensajeStock.classList.remove("d-none");
            btnConfirmar.disabled = true;
            document.getElementById("pedido_total").value = "—";
        } else {
            mensajeStock.classList.add("d-none");
            btnConfirmar.disabled = false;

            const total = cant * item.precio;
            document.getElementById("pedido_total").value = "$" + total.toFixed(2);
        }
    });

    
    modal.show();
}
document.getElementById("btnConfirmarPedido").addEventListener("click", function() {
this.disabled = true;
       this.innerHTML =
            '<i class="fas fa-spinner fa-spin me-2"></i> Procesando...';
    const datos = {
        idinjerto: document.getElementById("pedido_id").value,
        idcliente:localStorage.getItem("user_id"),
        cantidad: document.getElementById("pedido_cantidad").value
    };

    console.log("Datos a enviar: ", datos);

fetch("http://mysqltablas.atwebpages.com/myapi/apiplante.php?action=hacerpedido", {
        method: "POST",
        body: JSON.stringify(datos)
    })
   .then((response) => response.json())
            .then((data) => {
              
                if (data.success) {
                    const toast = new bootstrap.Toast(document.getElementById("toastSuccess"));
                    toast.show();
                modal.hide();
                location.reload();

                 //   alert("Registro exitoso.", data.data);
                   // window.location.href = "/iniciarsesion";
                    // formRegistro.reset();
                } else {
                    alert("Error al registrar: " + data.message);
                }
            })
            .catch((error) => {
                console.error("Error:", error);
                alert("Ocurrió un error al registrar.");
                 this.disabled = false;
                this.innerHTML =
                    '<i class="fas fa-save me-2"></i> Confirmar Pedido';
            });
});









    // Calcular total cuando cambie la duración


 

});


function getUser() {
    return JSON.parse(localStorage.getItem("user"));
}
document.getElementById("btnLogout").addEventListener("click", () => {
    localStorage.removeItem("user");
    window.location.reload();
});