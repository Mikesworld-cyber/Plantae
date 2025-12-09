<!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <span class="logo-icon">🌱</span>
            <span>Plantae</span>
        </div>
        <div class="nav-links" id="navLinks">
      <a href="/#inicio">Inicio</a>
<a href="/#calidad">Calidad</a>
<a href="/#productos">Productos</a>
<a href="/#comentarios">Comentarios</a>
<a href="/#contacto">Contacto</a>

            <a type="button" href="{{ route('login') }}" class="btn-login" id="btnLogin" >Iniciar Sesión</a>
            <button id="btnLogout" type="button" class="btn btn-danger" style="display:none;">
  Cerrar Sesión
</button>
        </div>
        <div class="menu-toggle" onclick="toggleMenu()"> 
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>
