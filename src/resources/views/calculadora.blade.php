<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f8;
        }

        .contenedor {
            width: 320px;
            margin: 80px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 12px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0b5ed7;
        }

        .resultado {
            margin-top: 20px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #198754;
        }
    </style>
</head>
<body>

<div class="contenedor">
    <h1>Calculadora</h1>

    <form id="form-suma">
        <label>
            Número A
            <input type="number" name="a" required>
        </label>

        <label>
            Número B
            <input type="number" name="b" required>
        </label>

        <button type="submit">Sumar</button>
    </form>

    <div id="resultado" class="resultado"></div>
</div>

<script>
    document.getElementById('form-suma').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('/api/productos/sumar', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('resultado').innerText =
                'Resultado: ' + data.resultado;
        });
    });
</script>

</body>
</html>