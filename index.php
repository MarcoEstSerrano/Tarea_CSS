<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CCS Solicitado para Prueba Corta 1</title>

  <style>
:root {
--primary-color: #003366;
}
h1 {
color: var(--primary-color);
font-family: Arial, sans-serif;
text-align: center;
font-size: 1.5rem;
}

p {
color: #444;
font-size: clamp(15px, 2vw, 18px);
text-align: justify;
line-height: 1.6;
max-width: 70ch;
}

.info {
background-color: #e6f2ff;
color: #003366;
font-family: Verdana, sans-serif;
font-size: 15px;
display: flex;
flex-direction: column;
padding: 16px;
border-radius: 8px;
}

button {
background-color: green;
color: white;
font-size: 14px;
text-decoration: none;
}
button:hover {
background-color: darkgreen;
}
button:focus {
outline: 3px solid black;
}

.card {
display: grid;
grid-template-rows: auto 1fr;
background-color: white;
max-width: 300px;
padding: 16px;
box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.content {
column-count: 2;
}
@media (max-width: 768px) {
.content {
column-count: 1;
}
}
  </style>

</head>
<body>

<header>
  <h1>Título</h1>
</header>

<main class="content"> <!-- AQUÍ usamos .content -->

  <div class="card">
    
    <div class="info"> <!-- AQUÍ usamos .info -->
      <p><?php echo $mensaje; ?></p>
    </div>

    <button>Click</button>
  </div>

</main>

<footer>
  <p>Derechos reservados</p>
</footer>

</body>
</html>

