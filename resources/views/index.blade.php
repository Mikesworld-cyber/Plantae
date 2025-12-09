@extends('app')

@section('title', 'GreenGrow Pro')

@section('content')
    <!-- Hero Section -->
    <section class="hero" id="inicio">
        <div class="floating-plants">🌿</div>
        <div class="floating-plants">🌱</div>
        <div class="floating-plants">🪴</div>
        <div class="floating-plants">🌾</div>
        <div class="floating-plants">🍃</div>
        <div class="floating-plants">🌳</div>

        <div class="hero-content">
            <div class="hero-text">
                <h1>Plantas Fuertes para Cosechas Abundantes</h1>
                <p>Cultive con confianza. Ofrecemos los mejores injertos del estado, seleccionados a mano para asegurar que su inversión crezca sana y dé el fruto que usted espera.</p>
                <div class="hero-buttons">
                    <button class="btn-primary" onclick="goToLogin()">
                        <span>🚀</span>
                        Comenzar Ahora
                    </button>
    
                </div>
            </div>

            <div class="hero-image">
                <div class="dashboard-preview">
                    <div style="background: linear-gradient(135deg, #ffffff, #f8f9fa); padding: 2rem; border-radius: 10px;">
 <div id="carouselExampleAutoplay" class="carousel slide mt-3" data-bs-ride="carousel" data-bs-interval="3000">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="{{ asset('images/campesino1.jpg') }}" class="d-block " alt="campesino1">
            </div>
            <div class="carousel-item">
              <img src="{{ asset('images/campesino2.jpg') }}" class="d-block " alt="campesino2">
            </div>
     
            <div class="carousel-item">
              <img src="{{ asset('images/campesino4.jpg') }}" class="d-block " alt="campesino4">
            </div>
        
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplay" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplay" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
 </div>
                </div>
            </div>
        </div>
    </section>

  
    <section class="features" id="calidad">
        <div class="section-header">
            <h2>Nuestra calidad</h2>
            <p>Ofrecemos plantas listas para aumentar tu productividad</p>
        </div>

        <div class="features-grid">
        <div class="feature-card" style="background-image: url('{{ asset('images/matas.jpg') }}');">

    <div class="card-content-overlay"> 
        <h3>Injertos de Frutales Cítricos</h3>
        <p>Naranjas, limones y mandarinas con alta tasa de prendimiento. Variedades certificadas para producción a gran escala.</p>
    </div>
</div>
            <div class="feature-card" style="background-image: url('{{ asset('images/mango.jpg') }}');">
                 <div class="card-content-overlay">
                <h3>Injertos de Frutales Exóticos</h3>
                <p>Aguacate, mango, pitahaya y más. Adaptados a climas locales con resistencia garantizada.</p>
                </div>
            </div>

            <div class="feature-card" style="background-image: url('{{ asset('images/certificados.jpg') }}');">
                 <div class="card-content-overlay">
                <h3>Patrones y Varetas Certificadas</h3>
                <p>Material genético de alta pureza. Ofrecemos patrones resistentes a enfermedades y varetas madre.</p>
                </div>
            </div>

            <div class="feature-card" style="background-image: url('{{ asset('images/asesoria.jpg') }}');">
                  <div class="card-content-overlay"> 
                <h3>Asesoría Profesional en Injerto</h3>
                <p>Nuestro equipo te guía en el proceso, desde la selección del patrón hasta el cuidado post-injerto.</p>
                </div>
            </div>

            
        </div>
    </section>


<section class="products-showcase-section" id="productos">
    <div class="container">
        <header class="section-header">
            <h2>Nuestros Injertos Destacados</h2>
            <p>Descubra las variedades más solicitadas y con la mayor garantía de prendimiento en nuestro vivero.</p>
        </header>

        
        <div class="injerto-carousel-wrapper">
            @forelse ($injertos as $injerto)
            <div class="injerto-slide">
                <div class="injerto-card">
                    <div class="injerto-image-container">
                        <img src="{{ $injerto['urlimagen'] }}" alt="Injerto de Naranja Valencia" class="injerto-image">
                        <span class="injerto-tag nuevo">Novedad</span>  
                    </div>
                    <div class="injerto-details">
                        <h3 class="injerto-title">{{ $injerto['nombre'] }}</h3>
                        <p class="injerto-short-desc">{{ $injerto['detalles'] }}</p>
                        <div class="injerto-pricing">
                            <span class="price-actual">{{ $injerto['precio'] }}</span>
                            <span class="price-unit">/unidad</span>
                        </div>
                        
                           <a href="#" 
               class="btn btn-gradient w-100 fw-bold py-3 rounded-3 shadow-sm contratar-btn"
               data-injerto-id="{{ $injerto['id'] }}"
               data-injerto-stock="{{ $injerto['stock'] }}"
               data-injerto-precio="{{ $injerto['precio'] }}"
               data-injerto-nombre="{{ $injerto['nombre'] }}"
         
>
                <i class="bi bi-lightning-charge me-2"></i>HACER PEDIDO

            </a>
                    </div>
                </div>
            </div>
              @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No se encontraron paquetes de internet disponibles.</td>
                </tr>


            @endforelse
               

          
            
            </div>
        
        <div class="view-all-cta">
            <a href="{{ route('catalogo') }}" class="secondary-button">Ver Catálogo Completo →</a>
        </div>

    </div>
</section>

    <!-- Benefits Section -->
    <section class="benefits" id="comentarios">
        <div class="section-header">
            <h2>Beneficios de Plantae</h2>
            <p>Aumenta tu productividad, con productos de calidad</p>
        </div>

        <div class="benefits-content">
            <div class="benefits-image">
                <div style="background-image: url('{{ asset('images/fonddo.jpg') }}'); padding: 3rem; border-radius: 20px; text-align: center;">
                    <div style="font-size: 8rem; margin-bottom: 1rem;">🌿</div>
                    <h3 style="color: white; font-size: 2rem; margin-bottom: 1rem;">Tu aliado</h3>
                    <p style="color: rgba(255,255,255,0.9); font-size: 1.1rem;">Todo en un solo lugar</p>
                </div>
            </div>

          <div class="testimonial-list">
    <div class="testimonial-item">
        <div class="testimonial-avatar">
            <img src="{{ asset('images/perfil2.jpg') }}" alt="Foto de Perfil de Cliente 1">
        </div>
        <div class="testimonial-content">
            <h4>María R. - Productora de Cítricos 🍊</h4>
            <p>"El injerto de naranja Valencia que compré superó mis expectativas. Crecimiento vigoroso y una tasa de prendimiento del 95%. ¡Mi huerto nunca se vio mejor!"</p>
        </div>
    </div>

    <div class="testimonial-item">
        <div class="testimonial-avatar">
            <img src="{{ asset('images/perfil1.jpg') }}" alt="Foto de Perfil de Cliente 2">
        </div>
        <div class="testimonial-content">
            <h4>Juan P. - Viverista Local 🌳</h4>
            <p>"La calidad de las vareta y el patrón es inigualable. La asesoría para el proceso de injerto fue crucial. ¡Un socio confiable para mi vivero!"</p>
        </div>
    </div>
    
    </div>
</section>

   
    <section class="plantae-cta-section">
    <div class="plantae-cta-wrapper">
        <h2 class="plantae-cta-headline">
            ¿Listo para Transformar tu Productividad?
        </h2>
        <p class="plantae-cta-subtext">
            Habla directamente con nuestros expertos en variedades de injertos. Te ayudamos a elegir la mejor opción para tu tierra.
        </p>

        <div class="plantae-contact-options">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3387.0141576531137!2d-89.34450332530542!3d20.268268613464897!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f57010440872339%3A0x11c02797747b5508!2sC%C3%ADtricos%20Akil!5e1!3m2!1ses-419!2smx!4v1765210840325!5m2!1ses-419!2smx" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            
            <a href="#" class="plantae-contact-button planta-btn-primary">
                
             Llama a Miguel Angel Cauich Pech
            </a>

            <a href="#" class="plantae-contact-button planta-btn-secondary">
              
              Manda correo a Simei Emmanuel Gomez Cruz
            </a>
            
        </div>
    </div>
</section>

    @endsection

 

    <script>
        // Toggle mobile menu
        function toggleMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('active');
        }

        // Scroll to section
        function scrollToSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                section.scrollIntoView({ behavior: 'smooth' });
            }
        }

        // Go to login (simulado)
        function goToLogin() {
            alert('🌱 Redirigiendo al sistema de login...\n\nPor ahora este es un demo del landing page.\nEn producción, aquí se redirigiría a la página de autenticación.');
        }

        // Navbar scroll effect
        let lastScroll = 0;
        const navbar = document.querySelector('.navbar');

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 100) {
                navbar.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.15)';
            } else {
                navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            }
            
            lastScroll = currentScroll;
        });

        // Animated counter for stats
        function animateCounter(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                element.textContent = value.toLocaleString();
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe feature cards
        document.querySelectorAll('.feature-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = `all 0.6s ease ${index * 0.1}s`;
            observer.observe(card);
        });

        // Observe benefit items
        document.querySelectorAll('.benefit-item').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-30px)';
            item.style.transition = `all 0.6s ease ${index * 0.15}s`;
            observer.observe(item);
        });

        // Animate stats on scroll
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    entry.target.classList.add('animated');
                    const values = entry.target.querySelectorAll('.value');
                    values.forEach(value => {
                        const text = value.textContent;
                        const num = parseInt(text.replace(/[^0-9]/g, ''));
                        if (!isNaN(num)) {
                            value.textContent = '0';
                            setTimeout(() => {
                                animateCounter(value, 0, num, 2000);
                            }, 300);
                        }
                    });
                }
            });
        }, { threshold: 0.5 });

        const statsPreview = document.querySelector('.stats-preview');
        if (statsPreview) {
            statsObserver.observe(statsPreview);
        }

        // Smooth scroll for all anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    document.getElementById('navLinks').classList.remove('active');
                }
            });
        });

        // Add parallax effect to hero
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const heroContent = document.querySelector('.hero-content');
            if (heroContent && scrolled < window.innerHeight) {
                heroContent.style.transform = `translateY(${scrolled * 0.3}px)`;
                heroContent.style.opacity = 1 - (scrolled / window.innerHeight);
            }
        });

        // Dynamic plant emoji generation
        function createFloatingPlant() {
            const plants = ['🌱', '🌿', '🪴', '🍃', '🌾', '🌳', '🌴', '🌵'];
            const plant = document.createElement('div');
            plant.className = 'floating-plants';
            plant.textContent = plants[Math.floor(Math.random() * plants.length)];
            plant.style.left = Math.random() * 100 + '%';
            plant.style.top = Math.random() * 100 + '%';
            plant.style.animationDuration = (Math.random() * 4 + 6) + 's';
            plant.style.fontSize = (Math.random() * 2 + 2) + 'rem';
            
            document.querySelector('.hero').appendChild(plant);
            
            setTimeout(() => plant.remove(), 10000);
        }

        // Generate random floating plants
        setInterval(createFloatingPlant, 5000);

        // Button ripple effect
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.background = 'rgba(255, 255, 255, 0.6)';
                ripple.style.transform = 'scale(0)';
                ripple.style.animation = 'ripple 0.6s ease-out';
                ripple.style.pointerEvents = 'none';
                
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Add ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
            
            button {
                position: relative;
                overflow: hidden;
            }
        `;
        document.head.appendChild(style);

        // Loading animation on page load
        window.addEventListener('load', () => {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });

        // Easter egg: Konami code
        let konamiCode = [];
        const konamiSequence = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];
        
        document.addEventListener('keydown', (e) => {
            konamiCode.push(e.key);
            konamiCode = konamiCode.slice(-10);
            
            if (konamiCode.join(',') === konamiSequence.join(',')) {
                alert('🎉 ¡Código secreto activado! 🌱✨\n\nHas desbloqueado el modo "Super Crecimiento" 🚀');
                document.body.style.animation = 'rainbow 2s infinite';
            }
        });

        const rainbowStyle = document.createElement('style');
        rainbowStyle.textContent = `
            @keyframes rainbow {
                0% { filter: hue-rotate(0deg); }
                100% { filter: hue-rotate(360deg); }
            }
        `;
        document.head.appendChild(rainbowStyle);

        // Console message for developers
        console.log('%c🌱 GreenGrow Pro', 'font-size: 24px; color: #2ecc71; font-weight: bold;');
        console.log('%c¡Bienvenido al sistema de gestión de invernaderos más avanzado!', 'font-size: 14px; color: #27ae60;');
        console.log('%c¿Interesado en nuestra API? Visita: https://api.greengrow.com/docs', 'font-size: 12px; color: #7f8c8d;');
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

