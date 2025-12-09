document.getElementById('formLogin').addEventListener("submit", function(event) {
        event.preventDefault();

        const formData = new FormData(this);
           
        // console.log(datos);
      
        fetch("http://mysqltablas.atwebpages.com/myapi/apiplante.php?action=login", {
            method: "POST",
            body: formData,
        })
            .then((response) => response.json())
            .then((data) => {
                console.log(data);
                if (data.success) {
                   //localStorage.setItem("token", data.data.token);
                   if(data.data.rol ='admin'){
    localStorage.setItem("user", JSON.stringify(data.data));
   localStorage.setItem("nombre", data.data.nombre_user);
   localStorage.setItem("user_id", data.data.user_id);
    window.location.href='/dashboard/resumen'; // recargar para aplicar cambios
}else {
        localStorage.setItem("user", JSON.stringify(data.data));
   localStorage.setItem("nombre", data.data.nombre_user);
   localStorage.setItem("user_id", data.data.user_id);
    window.location.href='/'; // recargar para aplicar cambios

}  
                } else {
                    alert("Error al iniciar sesiónn: " + data.message);
                }
            })
            .catch((error) => {
                console.error("Error:", error);
                alert("Ocurrió un error al iniciar sesión.");
            });
});
