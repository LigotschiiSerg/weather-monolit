<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weatherly</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/index.jsx'])
</head>
<body style="background-image: url('/images/background.png');
             background-size: cover; background-position: center;
              background-repeat: no-repeat;
              ">
    <div style="width: 65%; margin:0 auto;" id="app"></div>
</body>
</html>
