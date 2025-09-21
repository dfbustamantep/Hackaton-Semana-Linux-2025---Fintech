<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinanzaColaborativa - Gestión financiera comunitaria</title>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --success: #27ae60;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        header {
            background-color: var(--primary);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 1.5rem;
        }
        
        .nav-links a {
            /* Sin estilos personalizados */
        }
        
        .btn {
            display: inline-block;
            background: var(--secondary);
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .btn-accent {
            background: var(--accent);
        }
        
        .btn-accent:hover {
            background: #c0392b;
        }
        
        .hero {
            padding: 4rem 0;
            text-align: center;
            background: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
            color: white;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
        }
        
        .features {
            padding: 4rem 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--primary);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .feature-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 1rem;
        }
        
        .feature-card h3 {
            margin-bottom: 0.5rem;
            color: var(--primary);
        }
        
        .cta {
            background: var(--light);
            padding: 4rem 0;
            text-align: center;
        }
        
        footer {
            background: var(--primary);
            color: white;
            padding: 2rem 0;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <?php include_once('./navbar.php')?>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Gestión financiera colaborativa para todos</h1>
            <p>Una plataforma comunitaria que te ayuda a planificar tus gastos, ahorrar y aprender sobre educación financiera.</p>
        </div>
    </section>

    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title">Nuestros Módulos</h2>
            <div class="features-grid">
                <a href="/Hackaton/planificacion.php" style="text-decoration: none; color: inherit;">
                    <div class="feature-card">
                        <div class="feature-icon">💼</div>
                        <h3>Planificación</h3>
                        <p>Registra y organiza tus ingresos, gastos fijos y variables en un solo lugar.</p>
                    </div>
                </a>
                <a href="/Hackaton/presupuesto.php" style="text-decoration: none; color: inherit;">
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3>Presupuesto</h3>
                        <p>Crea y sigue presupuestos personalizados según tus metas financieras.</p>
                    </div>
                </a>
                <a href="/Hackaton/educacion.php" style="text-decoration: none; color: inherit;">
                    <div class="feature-card">
                        <div class="feature-icon">📚</div>
                        <h3>Educación</h3>
                        <p>Accede a contenido educativo sobre finanzas personales adaptado a todos los niveles.</p>
                    </div>
                </a>
                <a href="/Hackaton/comunidad.php" style="text-decoration: none; color: inherit;">
                    <div class="feature-card">
                        <div class="feature-icon">🤝</div>
                        <h3>Comunidad</h3>
                        <p>Conecta con otros usuarios, comparte tips y aprende de forma colaborativa.</p>
                    </div>
                </a>
                <a href="/Hackaton/analisis.php" style="text-decoration: none; color: inherit;">
                    <div class="feature-card">
                        <div class="feature-icon">🔍</div>
                        <h3>Análisis</h3>
                        <p>Visualiza tus patrones de gasto y recibe insights personalizados.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>¿Listo para tomar el control de tus finanzas?</h2>
            <p>Únete a nuestra comunidad y comienza tu camino hacia la libertad financiera.</p>
            
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 FinanzaColaborativa - Hackaton Fintech</p>
        </div>
    </footer>
</body>
</html>