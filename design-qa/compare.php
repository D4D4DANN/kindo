<?php
$mode = ($_GET['mode'] ?? 'provider') === 'client' ? 'client' : 'provider';
$reference = $mode === 'client' ? 'reference-client.png' : 'reference-provider.png';
$route = $mode === 'client' ? '../index4.php?cargar=iniciocliente' : '../index3.php?cargar=misservicios';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comparación visual Kindo</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#101827;color:#fff;font-family:Arial,sans-serif}.title{height:48px;display:flex;align-items:center;justify-content:center;font-weight:700}.compare{height:calc(100vh - 48px);display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:0 8px 8px}.pane{position:relative;overflow:hidden;background:#eef2f8;border-radius:8px}.label{position:absolute;z-index:2;top:10px;left:10px;background:#071f50;color:#fff;border-radius:999px;padding:7px 12px;font-size:12px}.pane img{width:100%;height:100%;object-fit:contain}.frame-wrap{position:absolute;inset:0;overflow:hidden}.frame-wrap iframe{border:0;width:200%;height:200%;transform:scale(.5);transform-origin:top left;background:#fff}
    </style>
</head>
<body>
    <div class="title">Kindo · referencia aprobada frente a implementación</div>
    <main class="compare">
        <section class="pane"><span class="label">Referencia</span><img src="<?php echo $reference; ?>" alt="Referencia visual"></section>
        <section class="pane"><span class="label">Implementación</span><div class="frame-wrap"><iframe src="<?php echo $route; ?>" title="Implementación actual"></iframe></div></section>
    </main>
</body>
</html>
