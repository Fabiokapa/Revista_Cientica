<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Vanguarda Académia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    <!-- Logo  -->
    <link href="/assets/img/LogoApp.png" rel="icon">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{asset('/assets/css/main.css')}}" rel="stylesheet">
    <link href="{{asset('/assets/css/style.css')}}" rel="stylesheet">

    <style>
        /* Cards */
         .small-box {
            border-radius: 10px;
            padding: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .small-box i {
            position: absolute;
            right: 15px;
            top: 15px;
            font-size: 3rem;
            opacity: .2;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    @include('components.sidebar')


       <!-- Alertas -->
       @include('components.alert')

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <!-- Content Area -->
        <main class="content-area">
            <div class="container">        
                <div class="row g-3 mt-3">

                    <div class="col-md-3">
                        <div class="small-box" style="background:#011835">
                            <h3 class="fw-bold text-white">{{$total_artigo ?? 0}}</h3>
                            <p>Total Artigos</p>
                            <i class="bi bi-folder"></i>
                        </div>
                    </div>

                    <!-- Rejeitados -->
                    <div class="col-md-3">
                        <div class="small-box" style="background:#011835">
                            <h3 class="fw-bold text-white">{{$total_autor ?? 0}}</h3>
                            <p>Autores total</p>
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="small-box" style="background:#011835">
                            <h3 class="fw-bold text-white">{{$total_revisor ?? 0}}</h3>
                            <p>Revisor total</p>
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                    </div>
    
                    <div class="col-md-3">
                        <div class="small-box" style="background:#011835">
                            <h3 class="fw-bold text-white">{{$total_editor ?? 0}}</h3>
                            <p>Editor total</p>
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                </div>
        
                <div class="card mt-4 p-5" style="background-color: #011835" id="grafico">
                    <h5 class="mb-3" style="color: #ffbb70">Evolução Mensal – {{ date('Y') }}</h5>
                    <canvas id="graficoLinha" height="180"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('graficoLinha').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                datasets: [
                    {
                        label: 'Artigos Científicos',
                        data: {!! json_encode($dadosArtigos) !!},
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.2)',
                        tension: 0.3
                    },
                    {
                        label: 'Autores Registados',
                        data: {!! json_encode($dadosAutores) !!},
                        borderColor: '#198754',
                        backgroundColor: 'rgba(25, 135, 84, 0.2)',
                        tension: 0.3
                    },
                    {
                        label: 'Revisores Científicos',
                        data: {!! json_encode($dadosRevisores) !!},
                        borderColor: '#ffc107',
                        backgroundColor: 'rgba(255, 193, 7, 0.2)',
                        tension: 0.3
                    },
                    {
                        label: 'Edições Científicos',
                        data: {!! json_encode($dadosEdicoes) !!},
                        borderColor: '#dc3545',
                        backgroundColor: 'rgba(220, 53, 69, 0.2)',
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { mode: 'index', intersect: false }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    </script>

    <script>
        // Toggle sidebar on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.querySelector('.topbar-toggle');
            const sidebar = document.querySelector('.sidebar');
            
            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth < 992) {
                    const isClickInsideSidebar = sidebar.contains(event.target);
                    const isClickInsideToggle = sidebarToggle.contains(event.target);
                    
                    if (!isClickInsideSidebar && !isClickInsideToggle && sidebar.classList.contains('show')) {
                        sidebar.classList.remove('show');
                    }
                }
            });
            
            // Auto-expand active menu
            const activeLink = document.querySelector('.nav-link.active');
            if (activeLink) {
                const parentCollapse = activeLink.closest('.collapse');
                if (parentCollapse) {
                    const bsCollapse = new bootstrap.Collapse(parentCollapse, {
                        toggle: false
                    });
                    bsCollapse.show();
                }
            }
            
            // Accordion functionality - close others when one opens
            const accordionToggles = document.querySelectorAll('.accordion-toggle');
            accordionToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const targetId = this.getAttribute('href');
                    const targetCollapse = document.querySelector(targetId);
                    
                    // If the clicked item is not already showing, close all others
                    if (!this.classList.contains('collapsed')) {
                        accordionToggles.forEach(otherToggle => {
                            if (otherToggle !== this) {
                                const otherTargetId = otherToggle.getAttribute('href');
                                const otherCollapse = document.querySelector(otherTargetId);
                                const bsOtherCollapse = bootstrap.Collapse.getInstance(otherCollapse);
                                
                                if (bsOtherCollapse && otherCollapse.classList.contains('show')) {
                                    bsOtherCollapse.hide();
                                }
                            }
                        });
                    }
                });
            });
        });
    </script>

</body>
</html>