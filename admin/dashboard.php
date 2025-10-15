<?php
    require '../auth/auth.php';
    require 'Game.php'; 

    $game = new Game;
    $games = $game->transaksi();

    $auth = new Auth;
    if($auth->cekLogin()){
        $auth->cekRole('admin');
    }else{
        header("Location: ../auth/login.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="../nav.css">
        <style>
            #chartContainer{
                margin-top: 120px;
            }

            .container{
                padding: 0px 50px;
            }
        </style>
</head>
<body>
    <div class="container">
        <?php require "../nav.php" ?>
        
        <div id="chartContainer" style="height: 570px; width: 100%;"></div>
        <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    </div>
    
    <script>
    window.onload = function () {

    var chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        theme: "light2", // "light1", "light2", "dark1", "dark2"
        title:{
            text: "total penjualan tertinggi"
        },  
        axisY: {
            title: "Total penjualan"
        },
        data: [{        
            type: "column", 
            dataPoints: <?php echo json_encode($games, JSON_NUMERIC_CHECK); ?> 
        }]
    });
    chart.render();

    }
    </script>
</body>
</html>