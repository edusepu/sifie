<x-app-layout>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #081E4B !important;
           /*  background: linear-gradient(135deg, #081E4B 0%, #0a2555 40%, #0d2d66 100%) !important; */
            min-height: 100vh;
           /*  padding: 20px; */
        }
        /* main */
        main {
            background: #081E4B !important;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            background-color: #081E4B !important;
            background: #081E4B !important;

        }

        .jumbotron {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .main-title {
            font-family: 'Arial Black', sans-serif;
            font-size: 2.2rem;
            color: #EAEBE5;
            text-shadow: 0 2px 8px rgba(8, 30, 75, 0.5);
            margin-bottom: 40px;
            font-weight: 900;
            letter-spacing: 1px;
            line-height: 1.2;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px 20px;
            box-shadow: 0 8px 25px rgba(8, 30, 75, 0.15);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            min-height: 140px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            text-align: center;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #081E4B, #199CAE);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .card:hover::before {
            transform: scaleX(1);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(8, 30, 75, 0.2);
            background: rgba(255, 255, 255, 1);
        }

        .card.disabled-link {
            opacity: 0.6;
            cursor: not-allowed;
            background: rgba(165, 159, 151, 0.3);
        }

        .card.disabled-link:hover {
            transform: none;
            box-shadow: 0 8px 25px rgba(8, 30, 75, 0.15);
        }

        .card-icon {
            width: 45px;
            height: 45px;
            margin: 0 auto 12px;
            background: linear-gradient(135deg, #081E4B, #199CAE);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: white;
            box-shadow: 0 6px 15px rgba(8, 30, 75, 0.3);
            flex-shrink: 0;
        }

        .card-body {
            font-size: 0.95rem;
            font-weight: 600;
            color: #081E4B;
            text-align: center;
            line-height: 1.3;
            margin-bottom: 8px;
        }

        .card-description {
            font-size: 0.8rem;
            color: #666;
            text-align: center;
            line-height: 1.4;
            margin-top: 5px;
            flex-grow: 1;
        }

        .card-arrow {
            position: absolute;
            bottom: 15px;
            right: 15px;
            color: #199CAE;
            font-size: 16px;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .card:hover .card-arrow {
            opacity: 1;
            transform: translateX(3px);
        }

        .disabled-link .card-arrow {
            display: none;
        }

        .disabled-lock {
            position: absolute;
            top: 15px;
            right: 15px;
            color: #A59F97;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .main-title {
                font-size: 1.8rem;
                margin-bottom: 40px;
            }

            .cards-container {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .card {
                padding: 20px 15px;
                min-height: 130px;
            }
        }

        /* Iconos específicos para cada módulo */
        .icon-novedades::before { content: "📋"; }
        .icon-tarjetas::before { content: "🆔"; }
        .icon-tickets::before { content: "🎫"; }
        .icon-salida::before { content: "🚪"; }
        .icon-efectos::before { content: "📦"; }
        .icon-guardia::before { content: "🛡️"; }
        .icon-guia::before { content: "📞"; }

        .no-seleccionable {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
    </style>


    <div class="container">
        <div class="jumbotron no-seleccionable">
            <h1 class="main-title">
                SISTEMA INTEGRAL DE LA FACULTAD DE INGENIERÍA DEL EJÉRCITO
            </h1>

            <div class="cards-container">
                <!-- Parte de Novedades -->
                @can('novedades.ver')
                <a href="{{ route('parte-novedades.index') }}" class="card-link">
                    <div class="card">
                        <div class="card-icon icon-novedades"></div>
                        <div class="card-body">PARTE DE NOVEDADES</div>
                        <div class="card-description">Confección y consulta del parte diario de novedades</div>
                        <div class="card-arrow">→</div>
                    </div>
                </a>
                @else
                    <div class="card disabled-link">
                        <div class="card-icon icon-novedades"></div>
                        <div class="card-body">PARTE DE NOVEDADES</div>
                        <div class="card-description">Confección y consulta del parte diario de novedades</div>
                        <div class="disabled-lock">🔒</div>
                    </div>
                @endcan

                <!-- Tickets (con permiso) -->
                @can('tickets.ver')
                <a href="{{ route('tickets.index') }}" class="card-link">
                    <div class="card">
                        <div class="card-icon icon-tickets"></div>
                        <div class="card-body">TICKETS</div>
                        <div class="card-description">Sistema de gestión de tickets para soporte técnico y mantenimiento</div>
                        <div class="card-arrow">→</div>
                    </div>
                </a>
                @endcan

                <!-- Guía Telefónica -->
                @can('guia-telefonica.ver')
                <a href="{{ route('guia-telefonica.index') }}" class="card-link">
                    <div class="card">
                        <div class="card-icon icon-guia"></div>
                        <div class="card-body">GUÍA TELEFÓNICA</div>
                        <div class="card-description">Directorio telefónico institucional con personal y oficinas de la facultad</div>
                        <div class="card-arrow">→</div>
                    </div>
                </a>
                @else
                    <div class="card disabled-link">
                        <div class="card-icon icon-guia"></div>
                        <div class="card-body">GUÍA TELEFÓNICA</div>
                        <div class="card-description">Directorio telefónico institucional con personal y oficinas de la facultad</div>
                        <div class="disabled-lock">🔒</div>
                    </div>
                @endcan

                <!-- Salida de Guarnición -->
                @can('salida-guarnicion.ver')
                <a href="{{ route('salida-guarnicion.index') }}" class="card-link">
                    <div class="card">
                        <div class="card-icon icon-salida"></div>
                        <div class="card-body">SALIDA DE GUARNICIÓN</div>
                        <div class="card-description">Procesa las solicitudes de salida de guarnición del personal militar</div>
                        <div class="card-arrow">→</div>
                    </div>
                </a>
                @else
                    <div class="card disabled-link">
                        <div class="card-icon icon-salida"></div>
                        <div class="card-body">SALIDA DE GUARNICIÓN</div>
                        <div class="card-description">Procesa las solicitudes de salida de guarnición del personal militar</div>
                        <div class="disabled-lock">🔒</div>
                    </div>
                @endcan

                <!-- Tarjetas de Ingreso -->
                @can('tarjetas.ver')
                <a href="{{ route('solicitudTarjeta.index') }}" class="card-link">
                    <div class="card">
                        <div class="card-icon icon-tarjetas"></div>
                        <div class="card-body">TARJETAS DE INGRESO</div>
                        <div class="card-description">Administra las tarjetas de acceso y permisos de entrada a la facultad</div>
                        <div class="card-arrow">→</div>
                    </div>
                </a>
                @else
                    <div class="card disabled-link">
                        <div class="card-icon icon-tarjetas"></div>
                        <div class="card-body">TARJETAS DE INGRESO</div>
                        <div class="card-description">Administra las tarjetas de acceso y permisos de entrada a la facultad</div>
                        <div class="disabled-lock">🔒</div>
                    </div>
                @endcan

                <!-- Sistema de Efectos (solo para Administrador Efectos) -->
                @if(auth()->user()->hasRole('Administrador Efectos'))
                    <a href="{{ route('sifie.index') }}" class="card-link">
                        <div class="card">
                            <div class="card-icon icon-efectos"></div>
                            <div class="card-body">SISTEMA DE EFECTOS</div>
                            <div class="card-description">Control y seguimiento del inventario de efectos y computadoras</div>
                            <div class="card-arrow">→</div>
                        </div>
                    </a>
                @else
                    <div class="card disabled-link">
                        <div class="card-icon icon-efectos"></div>
                        <div class="card-body">SISTEMA DE EFECTOS</div>
                        <div class="card-description">Control y seguimiento del inventario de efectos y computadoras</div>
                        <div class="disabled-lock">🔒</div>
                    </div>
                @endif

                <!-- Guardia (solo para Administrador Efectos) -->
                @if(auth()->user()->hasRole('Administrador Efectos'))
                    <a href="{{ route('sifie.guardia') }}" class="card-link">
                        <div class="card">
                            <div class="card-icon icon-guardia"></div>
                            <div class="card-body">GUARDIA</div>
                            <div class="card-description">Visualización y control de las planillas de la guardia de prevención</div>
                            <div class="card-arrow">→</div>
                        </div>
                    </a>
                @else
                    <div class="card disabled-link">
                        <div class="card-icon icon-guardia"></div>
                        <div class="card-body">GUARDIA</div>
                        <div class="card-description">Visualización y control de las planillas de la guardia de prevención</div>
                        <div class="disabled-lock">🔒</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Efecto de entrada suave para las cards
        window.addEventListener('load', () => {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Efecto click para cards habilitadas
        document.querySelectorAll('.card:not(.disabled-link)').forEach(card => {
            card.addEventListener('click', function(e) {
                if (!this.classList.contains('disabled-link')) {
                    this.style.transform = 'translateY(-4px) scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = 'translateY(-8px) scale(1)';
                    }, 150);
                }
            });
        });
    </script>
</x-app-layout>
