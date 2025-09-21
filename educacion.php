<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Educación - FinanzaColaborativa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f7fa; }
        .container { width: 100%; }
        h1, h2 { color: #2c3e50; }
        .btn { background-color: #2c3e50; }
        .btn:hover { background-color: #1a252f; }
        .section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .course, .article, .test { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 4px; }
        .course h3, .article h3, .test h3 { margin-top: 0; color: #2c3e50; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #2c3e50; color: white; text-decoration: none; border-radius: 4px; }
        .btn:hover { background-color: #2c3e50  ; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #2c3e50; color: white; text-decoration: none; border-radius: 4px; }
        h3 { color: #2c3e50; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">

        <div class="section">
            <h2>Cursos sobre Responsabilidad Financiera</h2>
            <div class="course">
                <h3>Introducción a la Responsabilidad Financiera</h3>
                <p>Aprende los conceptos básicos para manejar tu dinero de manera responsable.</p>
                <a href="#" class="btn">Ver Curso</a>
            </div>
            <div class="course">
                <h3>Presupuesto y Ahorro</h3>
                <p>Estrategias para crear presupuestos efectivos y construir hábitos de ahorro.</p>
                <a href="#" class="btn">Ver Curso</a>
            </div>
            <div class="course">
                <h3>Gestión de Deudas</h3>
                <p>Cómo manejar y reducir deudas de manera inteligente.</p>
                <a href="#" class="btn">Ver Curso</a>
            </div>
        </div>

        <div class="section">
            <h2>Artículos</h2>
            <div class="article">
                <h3>¿Por qué es importante ahorrar?</h3>
                <p>Un artículo sobre los beneficios del ahorro a largo plazo.</p>
                <a href="#" class="btn">Leer Artículo</a>
            </div>
            <div class="article">
                <h3>Consejos para invertir principiantes</h3>
                <p>Guía básica para empezar a invertir de forma segura.</p>
                <a href="#" class="btn">Leer Artículo</a>
            </div>
            <div class="article">
                <h3>Entendiendo los intereses compuestos</h3>
                <p>Explicación de cómo funcionan los intereses compuestos.</p>
                <a href="#" class="btn">Leer Artículo</a>
            </div>
        </div>

        <div class="section">
            <h2>Tests y Evaluaciones</h2>
            <div class="test">
                <h3>Test de Conocimientos Básicos de Finanzas</h3>
                <p>Evalúa tus conocimientos con este quiz interactivo.</p>
                <a href="#" class="btn">Tomar Test</a>
            </div>
            <div class="test">
                <h3>Evaluación de Hábitos Financieros</h3>
                <p>Descubre cómo mejorar tus hábitos financieros.</p>
                <a href="#" class="btn">Tomar Evaluación</a>
            </div>
        </div>

        <div class="section">
            <h2>Videos Educativos</h2>
            <div class="video">
                <h3>Introducción a la Educación Financiera</h3>
                <p>Un video básico para empezar a entender las finanzas personales.</p>
                <a href="#" class="btn">Ver Video</a>
            </div>
            <div class="video">
                <h3>Cómo Crear un Presupuesto</h3>
                <p>Tutorial paso a paso para elaborar tu presupuesto mensual.</p>
                <a href="#" class="btn">Ver Video</a>
            </div>
            <div class="video">
                <h3>Estrategias de Ahorro</h3>
                <p>Consejos prácticos para ahorrar más y mejor.</p>
                <a href="#" class="btn">Ver Video</a>
            </div>
        </div>
    </div>
</body>
</html>