<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flores de Girasol</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom, #87CEEB, #E0F7FA);
            min-height: 100vh;
            text-align: center;
        }
        
        h1 {
            color: #2E7D32;
            text-shadow: 1px 1px 2px white;
        }
        
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 20px 0;
        }
        
        canvas {
            background-color: lightgray;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin: 10px;
        }
        
        .controls {
            margin: 15px 0;
            padding: 15px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 600px;
        }
        
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            margin: 5px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #2E7D32;
        }
        
        .code-container {
            text-align: left;
            background-color: #f5f5f5;
            padding: 20px;
            border-radius: 10px;
            margin: 20px auto;
            max-width: 800px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }
        
        pre {
            white-space: pre-wrap;
            font-family: 'Consolas', monospace;
        }
        
        .explanation {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            margin: 20px auto;
            max-width: 800px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <h1>Flores de Girasol con Canvas</h1>
    
    <div class="container">
        <canvas width="600" height="400"></canvas>
        
        <div class="controls">
            <button onclick="dibujarFlor()">Dibujar Flor</button>
            <button onclick="dibujarGirasol()">Dibujar Girasol</button>
            <button onclick="dibujarJardin()">Dibujar Jardín</button>
            <button onclick="limpiarCanvas()">Limpiar</button>
        </div>
    </div>
    
    <div class="explanation">
        <h2>¿Cómo funciona?</h2>
        <p>Este código utiliza el elemento Canvas de HTML5 para dibujar flores. Cada flor se compone de:</p>
        <ul>
            <li>Un centro (círculo marrón)</li>
            <li>Pétalos (círculos amarillos alrededor del centro)</li>
            <li>Tallo (línea verde)</li>
            <li>Hojas (elipses verdes)</li>
        </ul>
        <p>Puedes hacer clic en los botones para dibujar diferentes tipos de flores.</p>
    </div>
    
    <div class="code-container">
        <h3>Código JavaScript utilizado:</h3>
        <pre>
// Obtener el elemento canvas y su contexto
var pantalla = document.querySelector("canvas");
var pincel = pantalla.getContext("2d");

// Función para dibujar un círculo
function dibujarCirculo(x, y, radio, color) {
    pincel.fillStyle = color;
    pincel.beginPath();
    pincel.arc(x, y, radio, 0, 2 * Math.PI);
    pincel.fill();
}

// Función para dibujar una línea
function dibujarLinea(xInicio, yInicio, xFin, yFin, grosor, color) {
    pincel.strokeStyle = color;
    pincel.lineWidth = grosor;
    pincel.beginPath();
    pincel.moveTo(xInicio, yInicio);
    pincel.lineTo(xFin, yFin);
    pincel.stroke();
}

// Función para dibujar una flor simple
function dibujarFlor() {
    // Limpiar el canvas
    pincel.fillStyle = "lightgray";
    pincel.fillRect(0, 0, 600, 400);
    
    // Dibujar tallo
    dibujarLinea(300, 400, 300, 250, 5, "#2E7D32");
    
    // Dibujar hojas
    dibujarCirculo(320, 320, 15, "#2E7D32");
    dibujarCirculo(280, 300, 15, "#2E7D32");
    
    // Dibujar pétalos
    dibujarCirculo(300, 200, 60, "#FFEB3B"); // Centro amarillo
    dibujarCirculo(300, 160, 20, "#FF5722"); // Pétalo superior
    dibujarCirculo(340, 200, 20, "#FF5722"); // Pétalo derecho
    dibujarCirculo(300, 240, 20, "#FF5722"); // Pétalo inferior
    dibujarCirculo(260, 200, 20, "#FF5722"); // Pétalo izquierdo
    
    // Dibujar centro de la flor
    dibujarCirculo(300, 200, 15, "#795548");
}

// Función para dibujar un girasol
function dibujarGirasol() {
    // Limpiar el canvas
    pincel.fillStyle = "lightgray";
    pincel.fillRect(0, 0, 600, 400);
    
    // Dibujar tallo
    dibujarLinea(300, 400, 300, 220, 8, "#388E3C");
    
    // Dibujar hojas
    dibujarCirculo(320, 320, 20, "#388E3C");
    dibujarCirculo(280, 300, 20, "#388E3C");
    
    // Dibujar pétalos de girasol
    dibujarCirculo(300, 200, 70, "#FBC02D"); // Centro amarillo
    
    // Dibujar centro del girasol
    dibujarCirculo(300, 200, 30, "#5D4037");
    
    // Dibujar semillas en el centro
    pincel.fillStyle = "#000000";
    for (let i = 0; i < 30; i++) {
        let angulo = i * (2 * Math.PI / 30);
        let x = 300 + Math.cos(angulo) * 20;
        let y = 200 + Math.sin(angulo) * 20;
        dibujarCirculo(x, y, 2, "#000000");
    }
}

// Función para dibujar un jardín con varias flores
function dibujarJardin() {
    // Limpiar el canvas
    pincel.fillStyle = "lightgray";
    pincel.fillRect(0, 0, 600, 400);
    
    // Dibujar múltiples flores
    dibujarFlorEnPosicion(150, 300, "#FF5722", "#5D4037");
    dibujarFlorEnPosicion(300, 250, "#E91E63", "#4A235A");
    dibujarFlorEnPosicion(450, 320, "#3F51B5", "#1B5E20");
    dibujarGirasolEnPosicion(200, 350);
    dibujarGirasolEnPosicion(400, 280);
}

// Función auxiliar para dibujar una flor en una posición específica
function dibujarFlorEnPosicion(x, y, colorPetales, colorCentro) {
    // Dibujar tallo
    dibujarLinea(x, 400, x, y + 50, 4, "#2E7D32");
    
    // Dibujar hojas
    dibujarCirculo(x + 20, y + 70, 12, "#2E7D32");
    dibujarCirculo(x - 20, y + 50, 12, "#2E7D32");
    
    // Dibujar pétalos
    dibujarCirculo(x, y, 40, colorPetales);
    
    // Dibujar centro de la flor
    dibujarCirculo(x, y, 15, colorCentro);
}

// Función auxiliar para dibujar un girasol en una posición específica
function dibujarGirasolEnPosicion(x, y) {
    // Dibujar tallo
    dibujarLinea(x, 400, x, y + 30, 6, "#388E3C");
    
    // Dibujar hojas
    dibujarCirculo(x + 15, y + 50, 15, "#388E3C");
    dibujarCirculo(x - 15, y + 40, 15, "#388E3C");
    
    // Dibujar pétalos de girasol
    dibujarCirculo(x, y, 50, "#FBC02D");
    
    // Dibujar centro del girasol
    dibujarCirculo(x, y, 20, "#5D4037");
    
    // Dibujar semillas en el centro
    pincel.fillStyle = "#000000";
    for (let i = 0; i < 20; i++) {
        let angulo = i * (2 * Math.PI / 20);
        let xSeed = x + Math.cos(angulo) * 15;
        let ySeed = y + Math.sin(angulo) * 15;
        dibujarCirculo(xSeed, ySeed, 2, "#000000");
    }
}

// Función para limpiar el canvas
function limpiarCanvas() {
    pincel.fillStyle = "lightgray";
    pincel.fillRect(0, 0, 600, 400);
}

// Dibujar una flor al cargar la página
dibujarFlor();
        </pre>
    </div>

    <script>
        // Obtener el elemento canvas y su contexto
        var pantalla = document.querySelector("canvas");
        var pincel = pantalla.getContext("2d");

        // Función para dibujar un círculo
        function dibujarCirculo(x, y, radio, color) {
            pincel.fillStyle = color;
            pincel.beginPath();
            pincel.arc(x, y, radio, 0, 2 * Math.PI);
            pincel.fill();
        }

        // Función para dibujar una línea
        function dibujarLinea(xInicio, yInicio, xFin, yFin, grosor, color) {
            pincel.strokeStyle = color;
            pincel.lineWidth = grosor;
            pincel.beginPath();
            pincel.moveTo(xInicio, yInicio);
            pincel.lineTo(xFin, yFin);
            pincel.stroke();
        }

        // Función para dibujar una flor simple
        function dibujarFlor() {
            // Limpiar el canvas
            pincel.fillStyle = "lightgray";
            pincel.fillRect(0, 0, 600, 400);
            
            // Dibujar tallo
            dibujarLinea(300, 400, 300, 250, 5, "#2E7D32");
            
            // Dibujar hojas
            dibujarCirculo(320, 320, 15, "#2E7D32");
            dibujarCirculo(280, 300, 15, "#2E7D32");
            
            // Dibujar pétalos
            dibujarCirculo(300, 200, 60, "#FFEB3B"); // Centro amarillo
            dibujarCirculo(300, 160, 20, "#FF5722"); // Pétalo superior
            dibujarCirculo(340, 200, 20, "#FF5722"); // Pétalo derecho
            dibujarCirculo(300, 240, 20, "#FF5722"); // Pétalo inferior
            dibujarCirculo(260, 200, 20, "#FF5722"); // Pétalo izquierdo
            
            // Dibujar centro de la flor
            dibujarCirculo(300, 200, 15, "#795548");
        }

        // Función para dibujar un girasol
        function dibujarGirasol() {
            // Limpiar el canvas
            pincel.fillStyle = "lightgray";
            pincel.fillRect(0, 0, 600, 400);
            
            // Dibujar tallo
            dibujarLinea(300, 400, 300, 220, 8, "#388E3C");
            
            // Dibujar hojas
            dibujarCirculo(320, 320, 20, "#388E3C");
            dibujarCirculo(280, 300, 20, "#388E3C");
            
            // Dibujar pétalos de girasol
            dibujarCirculo(300, 200, 70, "#FBC02D"); // Centro amarillo
            
            // Dibujar centro del girasol
            dibujarCirculo(300, 200, 30, "#5D4037");
            
            // Dibujar semillas en el centro
            pincel.fillStyle = "#000000";
            for (let i = 0; i < 30; i++) {
                let angulo = i * (2 * Math.PI / 30);
                let x = 300 + Math.cos(angulo) * 20;
                let y = 200 + Math.sin(angulo) * 20;
                dibujarCirculo(x, y, 2, "#000000");
            }
        }

        // Función para dibujar un jardín con varias flores
        function dibujarJardin() {
            // Limpiar el canvas
            pincel.fillStyle = "lightgray";
            pincel.fillRect(0, 0, 600, 400);
            
            // Dibujar múltiples flores
            dibujarFlorEnPosicion(150, 300, "#FF5722", "#5D4037");
            dibujarFlorEnPosicion(300, 250, "#E91E63", "#4A235A");
            dibujarFlorEnPosicion(450, 320, "#3F51B5", "#1B5E20");
            dibujarGirasolEnPosicion(200, 350);
            dibujarGirasolEnPosicion(400, 280);
        }

        // Función auxiliar para dibujar una flor en una posición específica
        function dibujarFlorEnPosicion(x, y, colorPetales, colorCentro) {
            // Dibujar tallo
            dibujarLinea(x, 400, x, y + 50, 4, "#2E7D32");
            
            // Dibujar hojas
            dibujarCirculo(x + 20, y + 70, 12, "#2E7D32");
            dibujarCirculo(x - 20, y + 50, 12, "#2E7D32");
            
            // Dibujar pétalos
            dibujarCirculo(x, y, 40, colorPetales);
            
            // Dibujar centro de la flor
            dibujarCirculo(x, y, 15, colorCentro);
        }

        // Función auxiliar para dibujar un girasol en una posición específica
        function dibujarGirasolEnPosicion(x, y) {
            // Dibujar tallo
            dibujarLinea(x, 400, x, y + 30, 6, "#388E3C");
            
            // Dibujar hojas
            dibujarCirculo(x + 15, y + 50, 15, "#388E3C");
            dibujarCirculo(x - 15, y + 40, 15, "#388E3C");
            
            // Dibujar pétalos de girasol
            dibujarCirculo(x, y, 50, "#FBC02D");
            
            // Dibujar centro del girasol
            dibujarCirculo(x, y, 20, "#5D4037");
            
            // Dibujar semillas en el centro
            pincel.fillStyle = "#000000";
            for (let i = 0; i < 20; i++) {
                let angulo = i * (2 * Math.PI / 20);
                let xSeed = x + Math.cos(angulo) * 15;
                let ySeed = y + Math.sin(angulo) * 15;
                dibujarCirculo(xSeed, ySeed, 2, "#000000");
            }
        }

        // Función para limpiar el canvas
        function limpiarCanvas() {
            pincel.fillStyle = "lightgray";
            pincel.fillRect(0, 0, 600, 400);
        }

        // Dibujar una flor al cargar la página
        dibujarFlor();
    </script>
</body>
</html>