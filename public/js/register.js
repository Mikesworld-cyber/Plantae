document.getElementById('formRegistro').addEventListener('submit', function(e) {
    e.preventDefault();
    

     const formData = new FormData(this);
     console.log(Array.from(formData.entries()));
const user_id_retornado = "";
     fetch("http://mysqltablas.atwebpages.com/myapi/apiplante.php?action=registro", {
            method: "POST",
            body: formData,
        })
            .then((response) => response.json())
            .then((data) => {
                console.log(data);
                if (data.success) {
                    const toast = new bootstrap.Toast(document.getElementById("toastSuccess"));
                    toast.show();
                location.href = '/login';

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
            });


    
  });